@php
    $isEdit = isset($quotation);
    $existingItems = old('items', $isEdit ? $quotation->items->toArray() : [
        ['item_name' => '', 'description' => '', 'quantity' => 1, 'unit' => 'Sq.Ft', 'rate' => 0, 'amount' => 0],
    ]);
@endphp

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <label class="form-label fw-semibold">Quotation # <span class="text-danger">*</span></label>
        <input type="text" name="quotation_number" class="form-control" value="{{ old('quotation_number', $isEdit ? $quotation->quotation_number : $nextNumber) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Quotation Date <span class="text-danger">*</span></label>
        <input type="date" name="quotation_date" class="form-control" value="{{ old('quotation_date', $isEdit ? $quotation->quotation_date?->format('Y-m-d') : date('Y-m-d')) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Valid Until</label>
        <input type="date" name="valid_until" class="form-control" value="{{ old('valid_until', $isEdit ? $quotation->valid_until?->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select">
            @foreach(['draft', 'sent', 'approved', 'rejected', 'expired'] as $st)
                <option value="{{ $st }}" @selected(old('status', $isEdit ? $quotation->status : 'draft') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <label class="form-label fw-semibold">Customer Name <span class="text-danger">*</span></label>
        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $isEdit ? $quotation->customer_name : '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Customer Phone</label>
        <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone', $isEdit ? $quotation->customer_phone : '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Customer Email</label>
        <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email', $isEdit ? $quotation->customer_email : '') }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Customer Address</label>
        <textarea name="customer_address" rows="2" class="form-control">{{ old('customer_address', $isEdit ? $quotation->customer_address : '') }}</textarea>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h6 class="fw-bold mb-0">Line Items</h6>
    <button type="button" id="add-item-row" class="btn btn-sm btn-outline-primary">
        <i class="bx bx-plus"></i> Add Item
    </button>
</div>

<div class="table-responsive mb-4">
    <table class="table table-bordered align-middle" id="quotation-items-table">
        <thead>
            <tr>
                <th style="min-width: 200px;">Item Name *</th>
                <th style="min-width: 200px;">Description</th>
                <th style="width: 110px;">Qty *</th>
                <th style="width: 110px;">Unit</th>
                <th style="width: 130px;">Rate (₹) *</th>
                <th style="width: 130px;">Amount (₹)</th>
                <th style="width: 60px;"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($existingItems as $idx => $item)
                <tr class="item-row">
                    <td>
                        <input type="text" name="items[{{ $idx }}][item_name]" class="form-control" value="{{ $item['item_name'] ?? '' }}" required>
                    </td>
                    <td>
                        <input type="text" name="items[{{ $idx }}][description]" class="form-control" value="{{ $item['description'] ?? '' }}">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0.01" name="items[{{ $idx }}][quantity]" class="form-control item-qty" value="{{ $item['quantity'] ?? 1 }}" required>
                    </td>
                    <td>
                        <input type="text" name="items[{{ $idx }}][unit]" class="form-control" value="{{ $item['unit'] ?? 'Sq.Ft' }}">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="items[{{ $idx }}][rate]" class="form-control item-rate" value="{{ $item['rate'] ?? 0 }}" required>
                    </td>
                    <td>
                        <input type="text" class="form-control item-amount bg-light" value="{{ number_format((float) (($item['quantity'] ?? 1) * ($item['rate'] ?? 0)), 2, '.', '') }}" readonly>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-item-row" title="Remove">
                            <i class="bx bx-trash"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <label class="form-label fw-semibold">Notes / Terms</label>
        <textarea name="notes" rows="4" class="form-control" placeholder="Delivery terms, warranty, payment schedule...">{{ old('notes', $isEdit ? $quotation->notes : '') }}</textarea>
    </div>
    <div class="col-md-5">
        <div class="card bg-light border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <strong id="summary-subtotal">₹0.00</strong>
                </div>
                <div class="mb-2">
                    <label class="form-label small text-muted mb-1">Discount (₹)</label>
                    <input type="number" step="0.01" min="0" name="discount_amount" id="discount-input" class="form-control form-control-sm" value="{{ old('discount_amount', $isEdit ? $quotation->discount_amount : 0) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Tax / GST (₹)</label>
                    <input type="number" step="0.01" min="0" name="tax_amount" id="tax-input" class="form-control form-control-sm" value="{{ old('tax_amount', $isEdit ? $quotation->tax_amount : 0) }}">
                </div>
                <div class="d-flex justify-content-between border-top pt-2 fs-5">
                    <strong>Total</strong>
                    <strong class="text-primary" id="summary-total">₹0.00</strong>
                </div>
            </div>
        </div>
    </div>
</div>

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.querySelector('#quotation-items-table tbody');
    const addBtn = document.getElementById('add-item-row');
    const discountInput = document.getElementById('discount-input');
    const taxInput = document.getElementById('tax-input');
    let nextIndex = tbody.querySelectorAll('tr.item-row').length;

    function recalc() {
        let subtotal = 0;
        tbody.querySelectorAll('tr.item-row').forEach(function (row) {
            const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
            const rate = parseFloat(row.querySelector('.item-rate').value) || 0;
            const amount = qty * rate;
            row.querySelector('.item-amount').value = amount.toFixed(2);
            subtotal += amount;
        });
        const discount = parseFloat(discountInput.value) || 0;
        const tax = parseFloat(taxInput.value) || 0;
        const total = Math.max(0, subtotal - discount + tax);

        document.getElementById('summary-subtotal').textContent = '₹' + subtotal.toFixed(2);
        document.getElementById('summary-total').textContent = '₹' + total.toFixed(2);
    }

    addBtn.addEventListener('click', function () {
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = `
            <td><input type="text" name="items[${nextIndex}][item_name]" class="form-control" required></td>
            <td><input type="text" name="items[${nextIndex}][description]" class="form-control"></td>
            <td><input type="number" step="0.01" min="0.01" name="items[${nextIndex}][quantity]" class="form-control item-qty" value="1" required></td>
            <td><input type="text" name="items[${nextIndex}][unit]" class="form-control" value="Sq.Ft"></td>
            <td><input type="number" step="0.01" min="0" name="items[${nextIndex}][rate]" class="form-control item-rate" value="0" required></td>
            <td><input type="text" class="form-control item-amount bg-light" value="0.00" readonly></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger remove-item-row" title="Remove">
                    <i class="bx bx-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        nextIndex++;
        recalc();
    });

    tbody.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-item-row');
        if (!btn) return;
        if (tbody.querySelectorAll('tr.item-row').length > 1) {
            btn.closest('tr.item-row').remove();
            recalc();
        }
    });

    tbody.addEventListener('input', recalc);
    discountInput.addEventListener('input', recalc);
    taxInput.addEventListener('input', recalc);
    recalc();
});
</script>
@endsection
