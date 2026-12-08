@php
    $isEdit = isset($quotation);
    $discountPercent = (float) ($companyDiscountPercent ?? \App\Models\CompanySetting::value('discount_amount') ?? 0);
    $applyDiscount = old('apply_discount', ($isEdit && (float) $quotation->discount_amount > 0) ? '1' : '0');
    $existingItems = old('items', $isEdit ? $quotation->items->toArray() : [
        [
            'item_name' => '',
            'description' => '',
            'width' => '',
            'height' => '',
            'quantity' => 1,
            'unit' => 'Sq.Ft',
            'rate' => 0,
        ],
    ]);
@endphp

<style>
    .qt-section-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(160, 90, 255, 0.14) 0%, rgba(27, 207, 180, 0.14) 100%);
        color: #A05AFF;
        font-size: 1.15rem;
    }
    .qt-card {
        border-radius: 20px !important;
        border: 1px solid rgba(226, 232, 240, 0.8) !important;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04) !important;
    }
    .qt-card:hover {
        transform: none !important;
    }
    .qt-item-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.15rem;
        margin-bottom: 1rem;
    }
    .qt-item-box .form-control {
        padding: 0.5rem 0.75rem !important;
        border-radius: 10px !important;
        font-size: 0.875rem;
        background: #ffffff !important;
    }
    .qt-item-box .form-label {
        font-size: 0.72rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .qt-summary-card {
        position: sticky;
        top: 90px;
        overflow: hidden;
    }
    .qt-summary-accent {
        height: 5px;
        background: linear-gradient(135deg, #A05AFF 0%, #1BCFB4 100%);
    }
    .qt-total-box {
        background: linear-gradient(135deg, rgba(160, 90, 255, 0.08) 0%, rgba(27, 207, 180, 0.08) 100%);
        border: 1px solid rgba(160, 90, 255, 0.18);
        border-radius: 14px;
        padding: 1rem 1.15rem;
    }
    .qt-row-badge {
        padding: 0.25rem 0.65rem;
        border-radius: 8px;
        background: linear-gradient(135deg, rgba(160, 90, 255, 0.14) 0%, rgba(27, 207, 180, 0.14) 100%);
        color: #7c3aed;
        font-size: 0.78rem;
        font-weight: 700;
    }
    .qt-thumb-wrap {
        position: relative;
        width: 68px;
        height: 68px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        background: #fff;
    }
    .qt-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .qt-thumb-remove {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: none;
        background: rgba(239, 68, 68, 0.9);
        color: #fff;
        font-size: 12px;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .apply-discount-radio {
        cursor: pointer;
    }
    .apply-discount-radio:checked {
        background-color: #A05AFF !important;
        border-color: #A05AFF !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='2' fill='%23fff'/%3e%3c/svg%3e") !important;
        background-position: center !important;
        background-repeat: no-repeat !important;
    }
</style>

@if($errors->any())
    <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4">
        <div class="fw-semibold mb-1"><i class="bx bx-error-circle me-1"></i> Please fix the following errors:</div>
        <ul class="mb-0 small ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <!-- Left 8 Columns -->
    <div class="col-xl-8">
        <!-- Quotation Details -->
        <div class="card qt-card mb-4">
            <div class="card-header d-flex align-items-center gap-2 pb-2">
                <span class="qt-section-icon"><i class="bx bx-file"></i></span>
                <div>
                    <h6 class="mb-0 fw-bold">Quotation Details</h6>
                    <small class="text-muted fw-normal">Reference number, dates, and status</small>
                </div>
            </div>
            <div class="card-body pt-3">
                <div class="row g-3">
                    <div class="col-sm-6 col-md-3">
                        <label class="form-label small fw-semibold text-muted text-uppercase">Quotation # <span class="text-danger">*</span></label>
                        <input type="text" name="quotation_number" class="form-control fw-semibold" value="{{ old('quotation_number', $isEdit ? $quotation->quotation_number : $nextNumber) }}" required>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <label class="form-label small fw-semibold text-muted text-uppercase">Date <span class="text-danger">*</span></label>
                        <input type="date" name="quotation_date" class="form-control" value="{{ old('quotation_date', $isEdit ? $quotation->quotation_date?->format('Y-m-d') : date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <label class="form-label small fw-semibold text-muted text-uppercase">Valid Until</label>
                        <input type="date" name="valid_until" class="form-control" value="{{ old('valid_until', $isEdit ? $quotation->valid_until?->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <label class="form-label small fw-semibold text-muted text-uppercase">Status</label>
                        <select name="status" class="form-select" style="border-radius: 12px; padding: 0.72rem 1rem;">
                            @foreach(['draft', 'sent', 'approved', 'rejected', 'expired'] as $st)
                                <option value="{{ $st }}" @selected(old('status', $isEdit ? $quotation->status : 'draft') === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="card qt-card mb-4">
            <div class="card-header d-flex align-items-center gap-2 pb-2">
                <span class="qt-section-icon"><i class="bx bx-user"></i></span>
                <div>
                    <h6 class="mb-0 fw-bold">Customer Information</h6>
                    <small class="text-muted fw-normal">Client contact and site address</small>
                </div>
            </div>
            <div class="card-body pt-3">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted text-uppercase">Customer Name <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control" placeholder="e.g. Rajesh Sharma" value="{{ old('customer_name', $isEdit ? $quotation->customer_name : '') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted text-uppercase">Phone Number</label>
                        <input type="text" name="customer_phone" class="form-control" placeholder="+91 98765 43210" value="{{ old('customer_phone', $isEdit ? $quotation->customer_phone : '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted text-uppercase">Email Address</label>
                        <input type="email" name="customer_email" class="form-control" placeholder="client@example.com" value="{{ old('customer_email', $isEdit ? $quotation->customer_email : '') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold text-muted text-uppercase">Site / Billing Address</label>
                        <textarea name="customer_address" rows="2" class="form-control" placeholder="Street, city, state, PIN...">{{ old('customer_address', $isEdit ? $quotation->customer_address : '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Line Items -->
        <div class="card qt-card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="qt-section-icon"><i class="bx bx-list-ul"></i></span>
                    <div>
                        <h6 class="mb-0 fw-bold">Line Items</h6>
                        <small class="text-muted fw-normal">Items, pricing &amp; product images</small>
                    </div>
                </div>
                <button type="button" id="add-item-row" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1">
                    <i class="bx bx-plus"></i> Add Item
                </button>
            </div>
            <div class="card-body pt-3" id="quotation-items-container">
                @foreach($existingItems as $idx => $item)
                    <div class="qt-item-box item-row">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <span class="qt-row-badge row-index">Item #{{ $loop->iteration }}</span>
                            <button type="button" class="btn btn-sm btn-outline-danger border-0 remove-item-row" title="Remove Item">
                                <i class="bx bx-trash"></i> Remove
                            </button>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Item Name *</label>
                                <input type="text" name="items[{{ $idx }}][item_name]" class="form-control" placeholder="e.g. 3-Track Sliding Window" value="{{ $item['item_name'] ?? '' }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Description</label>
                                <input type="text" name="items[{{ $idx }}][description]" class="form-control" placeholder="Optional details..." value="{{ $item['description'] ?? '' }}">
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label">Width (mm)</label>
                                <input type="number" step="0.01" min="0" name="items[{{ $idx }}][width]" class="form-control item-width" placeholder="e.g. 1320" value="{{ $item['width'] ?? '' }}">
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label">Height (mm)</label>
                                <input type="number" step="0.01" min="0" name="items[{{ $idx }}][height]" class="form-control item-height" placeholder="e.g. 1520" value="{{ $item['height'] ?? '' }}">
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6 col-md-2">
                                <label class="form-label">Width (In)</label>
                                <input type="text" class="form-control bg-light item-width-in" value="{{ !empty($item['width']) ? number_format((float) $item['width'] / 25.4, 2, '.', '') : '' }}" placeholder="0.00" readonly>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label">Height (In)</label>
                                <input type="text" class="form-control bg-light item-height-in" value="{{ !empty($item['height']) ? number_format((float) $item['height'] / 25.4, 2, '.', '') : '' }}" placeholder="0.00" readonly>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label">Rounded W (In)</label>
                                <input type="text" name="items[{{ $idx }}][rounded_width]" class="form-control bg-light item-rounded-w" value="{{ !empty($item['rounded_width']) ? (int) $item['rounded_width'] : '' }}" placeholder="0" readonly>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label">Rounded H (In)</label>
                                <input type="text" name="items[{{ $idx }}][rounded_height]" class="form-control bg-light item-rounded-h" value="{{ !empty($item['rounded_height']) ? (int) $item['rounded_height'] : '' }}" placeholder="0" readonly>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label">Total Sq.In</label>
                                <input type="text" class="form-control bg-light item-sq-in" value="{{ (!empty($item['rounded_width']) && !empty($item['rounded_height'])) ? ((int) $item['rounded_width'] * (int) $item['rounded_height']) : '' }}" placeholder="0" readonly>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label">Final Sq.Ft</label>
                                <input type="text" class="form-control bg-light fw-semibold text-primary item-final-sqft" value="{{ (!empty($item['rounded_width']) && !empty($item['rounded_height'])) ? number_format(((int) $item['rounded_width'] * (int) $item['rounded_height']) / 144, 2, '.', '') : '' }}" placeholder="0.00" readonly>
                            </div>
                        </div>

                        <div class="row g-2 pt-2 border-top align-items-end">
                            <div class="col-6 col-sm-3">
                                <label class="form-label">Quantity *</label>
                                <input type="number" step="0.01" min="0.01" name="items[{{ $idx }}][quantity]" class="form-control item-qty" value="{{ $item['quantity'] ?? 1 }}" required>
                            </div>
                            <div class="col-6 col-sm-3">
                                <label class="form-label">Unit</label>
                                <input type="text" name="items[{{ $idx }}][unit]" class="form-control bg-light" value="{{ $item['unit'] ?: 'Sq.Ft' }}" readonly>
                            </div>
                            <div class="col-6 col-sm-3">
                                <label class="form-label">Rate (₹) *</label>
                                <input type="number" step="0.01" min="0" name="items[{{ $idx }}][rate]" class="form-control item-rate" value="{{ $item['rate'] ?? 0 }}" required>
                            </div>
                            <div class="col-6 col-sm-3">
                                <label class="form-label">Amount (₹)</label>
                                <input type="text" name="items[{{ $idx }}][amount]" class="form-control bg-light fw-bold text-primary item-amount-input" value="{{ number_format((float) (($item['quantity'] ?? 1) * ($item['rate'] ?? 0)), 2, '.', '') }}" readonly>
                            </div>
                        </div>

                        <div class="mt-3 pt-2 border-top">
                            <label class="form-label">Product Images (Multiple)</label>
                            <input type="file" name="items[{{ $idx }}][images][]" class="form-control item-images-input" multiple accept="image/*">
                            <div class="d-flex flex-wrap gap-2 mt-2 item-existing-previews">
                                @foreach(($item['images'] ?? []) as $img)
                                    @php $imgPath = is_array($img) ? ($img['image_path'] ?? '') : $img->image_path; @endphp
                                    @if($imgPath)
                                        <div class="qt-thumb-wrap existing-thumb">
                                            <img src="{{ asset($imgPath) }}" alt="Product Image">
                                            <input type="hidden" name="items[{{ $idx }}][existing_images][]" value="{{ $imgPath }}">
                                            <button type="button" class="qt-thumb-remove remove-existing-img" title="Remove">&times;</button>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-2 item-new-previews"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Right 4 Columns: Sticky Summary & Notes -->
    <div class="col-xl-4">
        <div class="card qt-card qt-summary-card">
            <div class="qt-summary-accent"></div>
            <div class="card-header pb-2">
                <h6 class="mb-0 fw-bold">Quotation Summary</h6>
                <small class="text-muted fw-normal">Live totals &amp; terms</small>
            </div>
            <div class="card-body pt-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-semibold fs-6" id="summary-subtotal">₹0.00</span>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted text-uppercase mb-1 d-block">
                        Discount ({{ rtrim(rtrim(number_format($discountPercent, 2), '0'), '.') }}% from Settings)
                    </label>
                    <div class="d-flex gap-3 align-items-center mb-1">
                        <div class="form-check mb-0">
                            <input class="form-check-input apply-discount-radio" type="radio" name="apply_discount" id="discount-no" value="0" @checked($applyDiscount !== '1')>
                            <label class="form-check-label" for="discount-no">No</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input apply-discount-radio" type="radio" name="apply_discount" id="discount-yes" value="1" @checked($applyDiscount === '1')>
                            <label class="form-check-label" for="discount-yes">Yes ({{ rtrim(rtrim(number_format($discountPercent, 2), '0'), '.') }}%)</label>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between small text-muted">
                        <span>Discount Amount</span>
                        <span class="fw-semibold text-success" id="summary-discount">- ₹0.00</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted text-uppercase mb-1">Tax / GST (₹)</label>
                    <input type="number" step="0.01" min="0" name="tax_amount" id="tax-input" class="form-control" value="{{ old('tax_amount', $isEdit ? $quotation->tax_amount : 0) }}">
                </div>

                <div class="qt-total-box d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold text-dark">Grand Total</span>
                    <span class="fw-bold fs-4 text-primary" id="summary-total">₹0.00</span>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-muted text-uppercase mb-1">Notes / Terms</label>
                    <textarea name="notes" rows="3" class="form-control" placeholder="Delivery timeline, payment terms, warranty...">{{ old('notes', $isEdit ? $quotation->notes : '') }}</textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2 d-flex align-items-center justify-content-center gap-2">
                        <i class="bx bx-check-circle fs-5"></i>
                        <span>{{ $isEdit ? 'Update Quotation' : 'Save Quotation' }}</span>
                    </button>
                    <a href="{{ $isEdit ? route('admin.quotations.show', $quotation->id) : route('admin.quotations.index') }}" class="btn btn-outline-secondary py-2" style="border-radius: 12px;">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('quotation-items-container');
    const addBtn = document.getElementById('add-item-row');
    const discountRadios = document.querySelectorAll('.apply-discount-radio');
    const discountPercent = {{ $discountPercent }};
    const taxInput = document.getElementById('tax-input');
    let nextIndex = container.querySelectorAll('.item-row').length;

    function formatInr(num) {
        return '₹' + num.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function calculateSixInchMeasurement(widthMm, heightMm) {
        if (widthMm <= 0 || heightMm <= 0) {
            return null;
        }
        const widthInches = widthMm / 25.4;
        const heightInches = heightMm / 25.4;
        const roundedWidth = Math.ceil(Number((widthInches / 6).toFixed(9))) * 6;
        const roundedHeight = Math.ceil(Number((heightInches / 6).toFixed(9))) * 6;
        const totalSqInches = roundedWidth * roundedHeight;
        const finalSqFt = Math.round((totalSqInches / 144) * 100) / 100;

        return {
            widthInches: Math.round(widthInches * 100) / 100,
            heightInches: Math.round(heightInches * 100) / 100,
            roundedWidth,
            roundedHeight,
            totalSqInches,
            finalSqFt
        };
    }

    function updateRowMeasurement(row) {
        const wInput = row.querySelector('.item-width');
        const hInput = row.querySelector('.item-height');
        const qtyInput = row.querySelector('.item-qty');
        const wInInput = row.querySelector('.item-width-in');
        const hInInput = row.querySelector('.item-height-in');
        const rwInput = row.querySelector('.item-rounded-w');
        const rhInput = row.querySelector('.item-rounded-h');
        const sqInInput = row.querySelector('.item-sq-in');
        const finalSqFtInput = row.querySelector('.item-final-sqft');
        if (!wInput || !hInput || !qtyInput) return;

        const w = parseFloat(wInput.value) || 0;
        const h = parseFloat(hInput.value) || 0;
        const calc = calculateSixInchMeasurement(w, h);

        if (calc) {
            if (wInInput) wInInput.value = calc.widthInches.toFixed(2);
            if (hInInput) hInInput.value = calc.heightInches.toFixed(2);
            if (rwInput) rwInput.value = calc.roundedWidth;
            if (rhInput) rhInput.value = calc.roundedHeight;
            if (sqInInput) sqInInput.value = calc.totalSqInches;
            if (finalSqFtInput) finalSqFtInput.value = calc.finalSqFt.toFixed(2);
            qtyInput.value = calc.finalSqFt.toFixed(2);
        } else {
            if (wInInput) wInInput.value = '';
            if (hInInput) hInInput.value = '';
            if (rwInput) rwInput.value = '';
            if (rhInput) rhInput.value = '';
            if (sqInInput) sqInInput.value = '';
            if (finalSqFtInput) finalSqFtInput.value = '';
        }
    }

    function recalc() {
        let subtotal = 0;
        const rows = container.querySelectorAll('.item-row');
        rows.forEach(function (row, idx) {
            const badge = row.querySelector('.row-index');
            if (badge) badge.textContent = 'Item #' + (idx + 1);
            const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
            const rate = parseFloat(row.querySelector('.item-rate').value) || 0;
            const amount = qty * rate;
            const amountInput = row.querySelector('.item-amount-input');
            if (amountInput) amountInput.value = amount.toFixed(2);
            subtotal += amount;
        });
        const applyDiscount = document.querySelector('.apply-discount-radio:checked')?.value === '1';
        const discount = applyDiscount && discountPercent > 0
            ? Math.round(((subtotal * discountPercent) / 100) * 100) / 100
            : 0;
        const tax = parseFloat(taxInput.value) || 0;
        const total = Math.max(0, subtotal - discount + tax);

        document.getElementById('summary-subtotal').textContent = formatInr(subtotal);
        document.getElementById('summary-discount').textContent = '- ' + formatInr(discount);
        document.getElementById('summary-total').textContent = formatInr(total);
    }

    addBtn.addEventListener('click', function () {
        const box = document.createElement('div');
        box.className = 'qt-item-box item-row';
        box.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <span class="qt-row-badge row-index"></span>
                <button type="button" class="btn btn-sm btn-outline-danger border-0 remove-item-row" title="Remove Item">
                    <i class="bx bx-trash"></i> Remove
                </button>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Item Name *</label>
                    <input type="text" name="items[${nextIndex}][item_name]" class="form-control" placeholder="e.g. 3-Track Sliding Window" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Description</label>
                    <input type="text" name="items[${nextIndex}][description]" class="form-control" placeholder="Optional details...">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Width (mm)</label>
                    <input type="number" step="0.01" min="0" name="items[${nextIndex}][width]" class="form-control item-width" placeholder="e.g. 1320">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Height (mm)</label>
                    <input type="number" step="0.01" min="0" name="items[${nextIndex}][height]" class="form-control item-height" placeholder="e.g. 1520">
                </div>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-6 col-md-2">
                    <label class="form-label">Width (In)</label>
                    <input type="text" class="form-control bg-light item-width-in" placeholder="0.00" readonly>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Height (In)</label>
                    <input type="text" class="form-control bg-light item-height-in" placeholder="0.00" readonly>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Rounded W (In)</label>
                    <input type="text" name="items[${nextIndex}][rounded_width]" class="form-control bg-light item-rounded-w" placeholder="0" readonly>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Rounded H (In)</label>
                    <input type="text" name="items[${nextIndex}][rounded_height]" class="form-control bg-light item-rounded-h" placeholder="0" readonly>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Total Sq.In</label>
                    <input type="text" class="form-control bg-light item-sq-in" placeholder="0" readonly>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Final Sq.Ft</label>
                    <input type="text" class="form-control bg-light fw-semibold text-primary item-final-sqft" placeholder="0.00" readonly>
                </div>
            </div>
            <div class="row g-2 pt-2 border-top align-items-end">
                <div class="col-6 col-sm-3">
                    <label class="form-label">Quantity *</label>
                    <input type="number" step="0.01" min="0.01" name="items[${nextIndex}][quantity]" class="form-control item-qty" value="1" required>
                </div>
                <div class="col-6 col-sm-3">
                    <label class="form-label">Unit</label>
                    <input type="text" name="items[${nextIndex}][unit]" class="form-control bg-light" value="Sq.Ft" readonly>
                </div>
                <div class="col-6 col-sm-3">
                    <label class="form-label">Rate (₹) *</label>
                    <input type="number" step="0.01" min="0" name="items[${nextIndex}][rate]" class="form-control item-rate" value="0" required>
                </div>
                <div class="col-6 col-sm-3">
                    <label class="form-label">Amount (₹)</label>
                    <input type="text" name="items[${nextIndex}][amount]" class="form-control bg-light fw-bold text-primary item-amount-input" value="0.00" readonly>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top">
                <label class="form-label">Product Images (Multiple)</label>
                <input type="file" name="items[${nextIndex}][images][]" class="form-control item-images-input" multiple accept="image/*">
                <div class="d-flex flex-wrap gap-2 mt-2 item-new-previews"></div>
            </div>
        `;
        container.appendChild(box);
        nextIndex++;
        recalc();
    });

    container.addEventListener('click', function (e) {
        const removeImgBtn = e.target.closest('.remove-existing-img');
        if (removeImgBtn) {
            removeImgBtn.closest('.existing-thumb').remove();
            return;
        }
        const btn = e.target.closest('.remove-item-row');
        if (!btn) return;
        if (container.querySelectorAll('.item-row').length > 1) {
            btn.closest('.item-row').remove();
            recalc();
        }
    });

    container.addEventListener('change', function (e) {
        const input = e.target.closest('.item-images-input');
        if (!input) return;
        const previewBox = input.closest('.item-row').querySelector('.item-new-previews');
        previewBox.innerHTML = '';
        Array.from(input.files || []).forEach(function (file) {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                const wrap = document.createElement('div');
                wrap.className = 'qt-thumb-wrap';
                wrap.innerHTML = `<img src="${ev.target.result}" alt="Preview">`;
                previewBox.appendChild(wrap);
            };
            reader.readAsDataURL(file);
        });
    });

    container.addEventListener('input', function (e) {
        if (e.target.classList.contains('item-width') || e.target.classList.contains('item-height')) {
            const row = e.target.closest('.item-row');
            if (row) updateRowMeasurement(row);
        }
        recalc();
    });
    discountRadios.forEach(function (radio) {
        radio.addEventListener('change', recalc);
    });
    taxInput.addEventListener('input', recalc);
    recalc();
});
</script>
@endsection
