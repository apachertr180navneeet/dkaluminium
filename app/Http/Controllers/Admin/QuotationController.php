<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\Quotation;
use App\Services\MeasurementService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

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
        $companyDiscountPercent = (float) (CompanySetting::value('discount_amount') ?? 0);
        $companyGstPercent = (float) (CompanySetting::value('gst_percentage') ?? 0);
        return view('admin.quotation.create', compact('nextNumber', 'companyDiscountPercent', 'companyGstPercent'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateQuotation($request);

        $quotation = DB::transaction(function () use ($request, $validated) {
            [$itemsData, $subtotal] = $this->prepareItems($validated['items']);
            $discount = $this->resolveDiscountAmount($subtotal, $validated['apply_discount'] ?? '0');
            $tax = $this->resolveTaxAmount(max(0, $subtotal - $discount));
            $total = max(0, round($subtotal - $discount + $tax, 2));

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

            $this->persistItemsWithImages($quotation, $itemsData, array_keys($validated['items']), $request);

            return $quotation;
        });

        return redirect()->route('admin.quotations.show', $quotation->id)
            ->with('success', 'Quotation created successfully.');
    }

    public function show($id)
    {
        $quotation = Quotation::with('items.images')->findOrFail($id);
        $company = CompanySetting::first();

        return view('admin.quotation.show', compact('quotation', 'company'));
    }

    public function edit($id)
    {
        $quotation = Quotation::with('items.images')->findOrFail($id);
        $companyDiscountPercent = (float) (CompanySetting::value('discount_amount') ?? 0);
        $companyGstPercent = (float) (CompanySetting::value('gst_percentage') ?? 0);
        return view('admin.quotation.edit', compact('quotation', 'companyDiscountPercent', 'companyGstPercent'));
    }

    public function update(Request $request, $id)
    {
        $quotation = Quotation::with('items.images')->findOrFail($id);
        $validated = $this->validateQuotation($request, $quotation->id);

        DB::transaction(function () use ($request, $quotation, $validated) {
            [$itemsData, $subtotal] = $this->prepareItems($validated['items']);
            $discount = $this->resolveDiscountAmount($subtotal, $validated['apply_discount'] ?? '0');
            $tax = $this->resolveTaxAmount(max(0, $subtotal - $discount));
            $total = max(0, round($subtotal - $discount + $tax, 2));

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

            $keptPaths = [];
            foreach ($validated['items'] as $row) {
                foreach (($row['existing_images'] ?? []) as $path) {
                    $keptPaths[] = $path;
                }
            }
            foreach ($quotation->items as $oldItem) {
                foreach ($oldItem->images as $oldImage) {
                    if (!in_array($oldImage->image_path, $keptPaths, true)) {
                        $this->deletePublicImage($oldImage->image_path);
                    }
                }
            }

            $quotation->items()->delete();
            $this->persistItemsWithImages($quotation, $itemsData, array_keys($validated['items']), $request);
        });

        return redirect()->route('admin.quotations.show', $quotation->id)
            ->with('success', 'Quotation updated successfully.');
    }

    public function destroy($id)
    {
        $quotation = Quotation::with('items.images')->findOrFail($id);
        foreach ($quotation->items as $item) {
            foreach ($item->images as $image) {
                $this->deletePublicImage($image->image_path);
            }
        }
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
        $quotation = Quotation::with('items.images')->findOrFail($id);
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
            'apply_discount' => ['nullable', 'in:0,1'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:draft,sent,approved,rejected,expired'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_name' => ['nullable', 'string', 'max:255'],
            'items.*.series' => ['nullable', 'string', 'max:255'],
            'items.*.location' => ['nullable', 'string', 'max:255'],
            'items.*.design_name' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string', 'max:500'],
            'items.*.width' => ['nullable', 'numeric', 'min:0'],
            'items.*.height' => ['nullable', 'numeric', 'min:0'],
            'items.*.glazing' => ['nullable', 'string', 'max:255'],
            'items.*.profile_color' => ['nullable', 'string', 'max:255'],
            'items.*.mesh_type' => ['nullable', 'string', 'max:255'],
            'items.*.track' => ['nullable', 'string', 'max:255'],
            'items.*.track_ri' => ['nullable', 'string', 'max:255'],
            'items.*.sliding_sash' => ['nullable', 'string', 'max:255'],
            'items.*.sliding_sash_ri' => ['nullable', 'string', 'max:255'],
            'items.*.flyscreen_sash' => ['nullable', 'string', 'max:255'],
            'items.*.ai_rail' => ['nullable', 'string', 'max:255'],
            'items.*.accessories_type' => ['nullable', 'string', 'max:255'],
            'items.*.handle_type' => ['nullable', 'string', 'max:255'],
            'items.*.handle_color' => ['nullable', 'string', 'max:255'],
            'items.*.roller' => ['nullable', 'string', 'max:255'],
            'items.*.outer' => ['nullable', 'string', 'max:255'],
            'items.*.outer_ai' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.images' => ['nullable', 'array'],
            'items.*.images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'items.*.existing_images' => ['nullable', 'array'],
            'items.*.existing_images.*' => ['string', 'max:500'],
        ]);
    }

    private function persistItemsWithImages(Quotation $quotation, array $itemsData, array $itemKeys, Request $request): void
    {
        $uploadDir = public_path('uploads/quotations');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $rawItems = $request->input('items', []);

        foreach ($itemsData as $pos => $itemPayload) {
            $key = $itemKeys[$pos] ?? $pos;
            $createdItem = $quotation->items()->create($itemPayload);

            $existingImages = $rawItems[$key]['existing_images'] ?? [];
            foreach ($existingImages as $path) {
                if (is_string($path) && $path !== '') {
                    $createdItem->images()->create(['image_path' => $path]);
                }
            }

            $uploadedFiles = $request->file("items.{$key}.images", []);
            foreach ($uploadedFiles as $file) {
                if ($file && $file->isValid()) {
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $file->move($uploadDir, $filename);
                    $createdItem->images()->create([
                        'image_path' => 'uploads/quotations/' . $filename,
                    ]);
                }
            }
        }
    }

    private function deletePublicImage(string $relativePath): void
    {
        $fullPath = public_path($relativePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    private function prepareItems(array $rawItems): array
    {
        $items = [];
        $subtotal = 0;

        foreach ($rawItems as $row) {
            $width = isset($row['width']) && $row['width'] !== '' ? (float) $row['width'] : null;
            $height = isset($row['height']) && $row['height'] !== '' ? (float) $row['height'] : null;
            $qty = (float) $row['quantity'];

            if ($width !== null && $height !== null && $width > 0 && $height > 0) {
                $calc = MeasurementService::calculate($width, $height);
                $qty = $calc['final_sqft'];
            }

            $rate = (float) $row['rate'];
            $amount = round($qty * $rate, 2);
            $subtotal += $amount;

            $items[] = [
                'item_name' => $row['item_name'] ?? $row['design_name'],
                'series' => $row['series'] ?? null,
                'location' => $row['location'] ?? null,
                'design_name' => $row['design_name'],
                'description' => $row['description'] ?? null,
                'width' => $width,
                'height' => $height,
                'glazing' => $row['glazing'] ?? null,
                'profile_color' => $row['profile_color'] ?? null,
                'mesh_type' => $row['mesh_type'] ?? null,
                'track' => $row['track'] ?? null,
                'track_ri' => $row['track_ri'] ?? null,
                'sliding_sash' => $row['sliding_sash'] ?? null,
                'sliding_sash_ri' => $row['sliding_sash_ri'] ?? null,
                'flyscreen_sash' => $row['flyscreen_sash'] ?? null,
                'ai_rail' => $row['ai_rail'] ?? null,
                'accessories_type' => $row['accessories_type'] ?? null,
                'handle_type' => $row['handle_type'] ?? null,
                'handle_color' => $row['handle_color'] ?? null,
                'roller' => $row['roller'] ?? null,
                'outer' => $row['outer'] ?? null,
                'outer_ai' => $row['outer_ai'] ?? null,
                'quantity' => $qty,
                'unit' => $row['unit'] ?: 'Sq.Ft',
                'rate' => $rate,
                'amount' => $amount,
            ];
        }

        return [$items, round($subtotal, 2)];
    }

    private function resolveDiscountAmount(float $subtotal, string $applyDiscount): float
    {
        if ($applyDiscount !== '1') {
            return 0.0;
        }

        $percent = (float) (CompanySetting::value('discount_amount') ?? 0);
        if ($percent <= 0) {
            return 0.0;
        }

        return round(($subtotal * $percent) / 100, 2);
    }

    private function resolveTaxAmount(float $taxableSubtotal): float
    {
        $gstPercent = (float) (CompanySetting::value('gst_percentage') ?? 0);
        if ($gstPercent <= 0 || $taxableSubtotal <= 0) {
            return 0.0;
        }

        return round(($taxableSubtotal * $gstPercent) / 100, 2);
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
