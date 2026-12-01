<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\Quotation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    public function index(Request $request)
    {
        $query = Quotation::withCount('items')->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('quotation_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $quotations = $query->paginate(15)->withQueryString();

        return view('admin.quotation.index', compact('quotations'));
    }

    public function create()
    {
        $nextNumber = $this->generateQuotationNumber();
        return view('admin.quotation.create', compact('nextNumber'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateQuotation($request);

        $quotation = DB::transaction(function () use ($validated) {
            [$itemsData, $subtotal] = $this->prepareItems($validated['items']);
            $discount = (float) ($validated['discount_amount'] ?? 0);
            $tax = (float) ($validated['tax_amount'] ?? 0);
            $total = max(0, $subtotal - $discount + $tax);

            $quotation = Quotation::create([
                'quotation_number' => $validated['quotation_number'] ?: $this->generateQuotationNumber(),
                'quotation_date' => $validated['quotation_date'],
                'valid_until' => $validated['valid_until'] ?? null,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'customer_email' => $validated['customer_email'] ?? null,
                'customer_address' => $validated['customer_address'] ?? null,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'total_amount' => $total,
                'status' => $validated['status'] ?? 'draft',
                'notes' => $validated['notes'] ?? null,
            ]);

            $quotation->items()->createMany($itemsData);

            return $quotation;
        });

        return redirect()->route('admin.quotations.show', $quotation->id)
            ->with('success', 'Quotation created successfully.');
    }

    public function show($id)
    {
        $quotation = Quotation::with('items')->findOrFail($id);
        $company = CompanySetting::first();

        return view('admin.quotation.show', compact('quotation', 'company'));
    }

    public function edit($id)
    {
        $quotation = Quotation::with('items')->findOrFail($id);
        return view('admin.quotation.edit', compact('quotation'));
    }

    public function update(Request $request, $id)
    {
        $quotation = Quotation::findOrFail($id);
        $validated = $this->validateQuotation($request, $quotation->id);

        DB::transaction(function () use ($quotation, $validated) {
            [$itemsData, $subtotal] = $this->prepareItems($validated['items']);
            $discount = (float) ($validated['discount_amount'] ?? 0);
            $tax = (float) ($validated['tax_amount'] ?? 0);
            $total = max(0, $subtotal - $discount + $tax);

            $quotation->update([
                'quotation_number' => $validated['quotation_number'],
                'quotation_date' => $validated['quotation_date'],
                'valid_until' => $validated['valid_until'] ?? null,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'customer_email' => $validated['customer_email'] ?? null,
                'customer_address' => $validated['customer_address'] ?? null,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'total_amount' => $total,
                'status' => $validated['status'] ?? $quotation->status,
                'notes' => $validated['notes'] ?? null,
            ]);

            $quotation->items()->delete();
            $quotation->items()->createMany($itemsData);
        });

        return redirect()->route('admin.quotations.show', $quotation->id)
            ->with('success', 'Quotation updated successfully.');
    }

    public function destroy($id)
    {
        $quotation = Quotation::findOrFail($id);
        $quotation->delete();

        return redirect()->route('admin.quotations.index')
            ->with('success', 'Quotation deleted successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:draft,sent,approved,rejected,expired',
        ]);

        $quotation = Quotation::findOrFail($id);
        $quotation->update(['status' => $request->status]);

        return back()->with('success', 'Quotation status updated.');
    }

    public function duplicate($id)
    {
        $source = Quotation::with('items')->findOrFail($id);

        $copy = DB::transaction(function () use ($source) {
            $newQuotation = $source->replicate();
            $newQuotation->quotation_number = $this->generateQuotationNumber();
            $newQuotation->quotation_date = now()->toDateString();
            $newQuotation->status = 'draft';
            $newQuotation->save();

            foreach ($source->items as $item) {
                $newItem = $item->replicate();
                $newItem->quotation_id = $newQuotation->id;
                $newItem->save();
            }

            return $newQuotation;
        });

        return redirect()->route('admin.quotations.edit', $copy->id)
            ->with('success', 'Quotation duplicated.');
    }

    public function pdf($id)
    {
        $quotation = Quotation::with('items')->findOrFail($id);
        $company = CompanySetting::first();

        $pdf = Pdf::loadView('admin.quotation.pdf', compact('quotation', 'company'));
        return $pdf->stream($quotation->quotation_number . '.pdf');
    }

    private function validateQuotation(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:quotations,quotation_number' . ($ignoreId ? ',' . $ignoreId : '');

        return $request->validate([
            'quotation_number' => ['required', 'string', 'max:100', $uniqueRule],
            'quotation_date' => ['required', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:quotation_date'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_address' => ['nullable', 'string', 'max:1000'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:draft,sent,approved,rejected,expired'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string', 'max:500'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
        ]);
    }

    private function prepareItems(array $rawItems): array
    {
        $items = [];
        $subtotal = 0;

        foreach ($rawItems as $row) {
            $qty = (float) $row['quantity'];
            $rate = (float) $row['rate'];
            $amount = round($qty * $rate, 2);
            $subtotal += $amount;

            $items[] = [
                'item_name' => $row['item_name'],
                'description' => $row['description'] ?? null,
                'quantity' => $qty,
                'unit' => $row['unit'] ?: 'Sq.Ft',
                'rate' => $rate,
                'amount' => $amount,
            ];
        }

        return [$items, round($subtotal, 2)];
    }

    private function generateQuotationNumber(): string
    {
        $prefix = 'QT-' . date('Ym') . '-';
        $latest = Quotation::where('quotation_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('quotation_number');

        $seq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
