@php
    $isEdit = isset($quotation);
    $discountPercent = (float) ($companyDiscountPercent ?? \App\Models\CompanySetting::value('discount_amount') ?? 0);
    $applyDiscount = old('apply_discount', ($isEdit && (float) $quotation->discount_amount > 0) ? '1' : '0');
    $existingItems = old('items', $isEdit ? $quotation->items->toArray() : []);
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
        margin-bottom: 1.25rem;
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
    .qt-items-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.75rem 0.65rem;
    }
    .qt-items-table tbody td {
        padding: 0.75rem 0.65rem;
        vertical-align: middle;
        border-color: #f1f5f9;
        font-size: 0.875rem;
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
    .qt-thumb-wrap {
        position: relative;
        width: 48px;
        height: 48px;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        background: #fff;
        display: inline-block;
    }
    .qt-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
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

        <!-- Line Items Entry + Table -->
        <div class="card qt-card">
            <div class="card-header d-flex align-items-center gap-2 pb-2">
                <span class="qt-section-icon"><i class="bx bx-list-ul"></i></span>
                <div>
                    <h6 class="mb-0 fw-bold">Line Items</h6>
                    <small class="text-muted fw-normal">Fill item details and click Add Item to add it to the table below</small>
                </div>
            </div>
            <div class="card-body pt-3">
                <!-- Single Item Entry Box -->
                <div class="qt-item-box" id="item-entry-box">
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Item Name *</label>
                            <input type="text" id="entry-item-name" class="form-control" placeholder="e.g. 3-Track Sliding Window">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Description</label>
                            <input type="text" id="entry-description" class="form-control" placeholder="Optional details...">
                        </div>
                        <div class="col-6 col-md-2">
                            <label class="form-label">Width (mm)</label>
                            <input type="number" step="0.01" min="0" id="entry-width" class="form-control" placeholder="e.g. 1320">
                        </div>
                        <div class="col-6 col-md-2">
                            <label class="form-label">Height (mm)</label>
                            <input type="number" step="0.01" min="0" id="entry-height" class="form-control" placeholder="e.g. 1520">
                        </div>
                    </div>

                    <div class="row g-2 pt-2 border-top align-items-end">
                        <div class="col-6 col-sm-3">
                            <label class="form-label">Quantity *</label>
                            <input type="number" step="0.01" min="0.01" id="entry-quantity" class="form-control" value="1">
                        </div>
                        <div class="col-6 col-sm-3">
                            <label class="form-label">Unit</label>
                            <input type="text" id="entry-unit" class="form-control bg-light" value="Sq.Ft" readonly>
                        </div>
                        <div class="col-6 col-sm-3">
                            <label class="form-label">Rate (₹) *</label>
                            <input type="number" step="0.01" min="0" id="entry-rate" class="form-control" value="0">
                        </div>
                        <div class="col-6 col-sm-3">
                            <label class="form-label">Amount (₹)</label>
                            <input type="text" id="entry-amount" class="form-control bg-light fw-bold text-primary" value="0.00" readonly>
                        </div>
                    </div>

                    <div class="row g-2 mt-3 pt-2 border-top align-items-end">
                        <div class="col-md-8">
                            <label class="form-label">Product Images (Multiple)</label>
                            <input type="file" id="entry-images" class="form-control" multiple accept="image/*">
                            <div class="d-flex flex-wrap gap-2 mt-2" id="entry-images-preview"></div>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <button type="button" id="add-item-to-table" class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bx bx-plus"></i> Add Item
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Added Items Table -->
                <div class="table-responsive">
                    <table class="table table-hover qt-items-table align-middle mb-0" id="added-items-table">
                        <thead>
                            <tr>
                                <th style="width: 44px;">#</th>
                                <th style="min-width: 110px;">Images</th>
                                <th style="min-width: 190px;">Item &amp; Size</th>
                                <th class="text-end" style="width: 90px;">Qty</th>
                                <th style="width: 70px;">Unit</th>
                                <th class="text-end" style="width: 100px;">Rate (₹)</th>
                                <th class="text-end" style="width: 110px;">Amount (₹)</th>
                                <th class="text-center" style="width: 70px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="added-items-tbody">
                            @forelse($existingItems as $idx => $item)
                                @php
                                    $qty = (float) ($item['quantity'] ?? 1);
                                    $rate = (float) ($item['rate'] ?? 0);
                                    $amt = round($qty * $rate, 2);
                                @endphp
                                <tr class="added-item-row" data-amount="{{ $amt }}">
                                    <td class="row-num fw-bold">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach(($item['images'] ?? []) as $img)
                                                @php $imgPath = is_array($img) ? ($img['image_path'] ?? '') : $img->image_path; @endphp
                                                @if($imgPath)
                                                    <span class="qt-thumb-wrap">
                                                        <img src="{{ asset($imgPath) }}" alt="Product">
                                                    </span>
                                                    <input type="hidden" name="items[{{ $idx }}][existing_images][]" value="{{ $imgPath }}">
                                                @endif
                                            @endforeach
                                            @if(empty($item['images']))
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $item['item_name'] ?? '' }}</div>
                                        @if(!empty($item['width']) || !empty($item['height']))
                                            <small class="text-primary d-block">{{ $item['width'] ?? 0 }} mm × {{ $item['height'] ?? 0 }} mm</small>
                                        @endif
                                        @if(!empty($item['description']))
                                            <small class="text-muted">{{ $item['description'] }}</small>
                                        @endif
                                        <input type="hidden" name="items[{{ $idx }}][item_name]" value="{{ $item['item_name'] ?? '' }}">
                                        <input type="hidden" name="items[{{ $idx }}][description]" value="{{ $item['description'] ?? '' }}">
                                        <input type="hidden" name="items[{{ $idx }}][width]" value="{{ $item['width'] ?? '' }}">
                                        <input type="hidden" name="items[{{ $idx }}][height]" value="{{ $item['height'] ?? '' }}">
                                        <input type="hidden" name="items[{{ $idx }}][quantity]" value="{{ $qty }}">
                                        <input type="hidden" name="items[{{ $idx }}][unit]" value="{{ $item['unit'] ?: 'Sq.Ft' }}">
                                        <input type="hidden" name="items[{{ $idx }}][rate]" value="{{ $rate }}">
                                    </td>
                                    <td class="text-end">{{ number_format($qty, 2) }}</td>
                                    <td>{{ $item['unit'] ?: 'Sq.Ft' }}</td>
                                    <td class="text-end">{{ number_format($rate, 2) }}</td>
                                    <td class="text-end fw-bold text-primary">{{ number_format($amt, 2) }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger border-0 remove-added-row" title="Remove">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr id="empty-items-row">
                                    <td colspan="8" class="text-center text-muted py-4">
                                        No items added yet. Fill the fields above and click <strong>+ Add Item</strong>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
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
    const entryName = document.getElementById('entry-item-name');
    const entryDesc = document.getElementById('entry-description');
    const entryWidth = document.getElementById('entry-width');
    const entryHeight = document.getElementById('entry-height');
    const entryQty = document.getElementById('entry-quantity');
    const entryUnit = document.getElementById('entry-unit');
    const entryRate = document.getElementById('entry-rate');
    const entryAmount = document.getElementById('entry-amount');
    const entryImages = document.getElementById('entry-images');
    const entryPreview = document.getElementById('entry-images-preview');
    const addBtn = document.getElementById('add-item-to-table');

    const tbody = document.getElementById('added-items-tbody');
    const discountRadios = document.querySelectorAll('.apply-discount-radio');
    const discountPercent = {{ $discountPercent }};
    const taxInput = document.getElementById('tax-input');
    const formEl = tbody.closest('form');

    let nextIndex = tbody.querySelectorAll('tr.added-item-row').length;
    let entryPreviewDataUrls = [];

    function formatInr(num) {
        return '₹' + num.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str || '';
        return div.innerHTML;
    }

    function calculateSixInchMeasurement(widthMm, heightMm) {
        if (widthMm <= 0 || heightMm <= 0) return null;
        const widthInches = widthMm / 25.4;
        const heightInches = heightMm / 25.4;
        const roundedWidth = Math.ceil(Number((widthInches / 6).toFixed(9))) * 6;
        const roundedHeight = Math.ceil(Number((heightInches / 6).toFixed(9))) * 6;
        const totalSqInches = roundedWidth * roundedHeight;
        const finalSqFt = Math.round((totalSqInches / 144) * 100) / 100;
        return { finalSqFt };
    }

    function updateEntryCalc() {
        const w = parseFloat(entryWidth.value) || 0;
        const h = parseFloat(entryHeight.value) || 0;
        const calc = calculateSixInchMeasurement(w, h);
        if (calc) {
            entryQty.value = calc.finalSqFt.toFixed(2);
        }
        const qty = parseFloat(entryQty.value) || 0;
        const rate = parseFloat(entryRate.value) || 0;
        entryAmount.value = (qty * rate).toFixed(2);
    }

    function recalcTotals() {
        let subtotal = 0;
        const rows = tbody.querySelectorAll('tr.added-item-row');
        rows.forEach(function (row, idx) {
            const numCell = row.querySelector('.row-num');
            if (numCell) numCell.textContent = idx + 1;
            subtotal += parseFloat(row.dataset.amount) || 0;
        });

        const emptyRow = document.getElementById('empty-items-row');
        if (emptyRow) {
            emptyRow.style.display = rows.length === 0 ? '' : 'none';
        }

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

    entryWidth.addEventListener('input', updateEntryCalc);
    entryHeight.addEventListener('input', updateEntryCalc);
    entryQty.addEventListener('input', updateEntryCalc);
    entryRate.addEventListener('input', updateEntryCalc);

    entryImages.addEventListener('change', function () {
        entryPreview.innerHTML = '';
        entryPreviewDataUrls = [];
        const files = Array.from(entryImages.files || []);
        files.forEach(function (file, i) {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                entryPreviewDataUrls[i] = ev.target.result;
                const wrap = document.createElement('span');
                wrap.className = 'qt-thumb-wrap';
                wrap.innerHTML = `<img src="${ev.target.result}" alt="Preview">`;
                entryPreview.appendChild(wrap);
            };
            reader.readAsDataURL(file);
        });
    });

    function addEntryToTable(showAlertIfEmpty) {
        const name = entryName.value.trim();
        if (!name) {
            if (showAlertIfEmpty) {
                entryName.focus();
                if (typeof setFlesh === 'function') setFlesh('error', 'Please enter Item Name');
            }
            return false;
        }

        const desc = entryDesc.value.trim();
        const width = entryWidth.value.trim();
        const height = entryHeight.value.trim();
        const qty = parseFloat(entryQty.value) || 0;
        if (qty <= 0) {
            entryQty.focus();
            if (typeof setFlesh === 'function') setFlesh('error', 'Quantity must be greater than 0');
            return false;
        }
        const unit = entryUnit.value || 'Sq.Ft';
        const rate = parseFloat(entryRate.value) || 0;
        const amt = Math.round(qty * rate * 100) / 100;

        const idx = nextIndex++;
        const tr = document.createElement('tr');
        tr.className = 'added-item-row';
        tr.dataset.amount = amt.toFixed(2);

        const thumbsHtml = entryPreviewDataUrls.length > 0
            ? entryPreviewDataUrls.filter(Boolean).map(src => `<span class="qt-thumb-wrap"><img src="${src}" alt="Product"></span>`).join('')
            : '<span class="text-muted small">—</span>';

        const sizeHtml = (width || height)
            ? `<small class="text-primary d-block">${escapeHtml(width || '0')} mm × ${escapeHtml(height || '0')} mm</small>`
            : '';
        const descHtml = desc
            ? `<small class="text-muted">${escapeHtml(desc)}</small>`
            : '';

        tr.innerHTML = `
            <td class="row-num fw-bold"></td>
            <td><div class="d-flex flex-wrap gap-1">${thumbsHtml}</div></td>
            <td>
                <div class="fw-semibold text-dark">${escapeHtml(name)}</div>
                ${sizeHtml}
                ${descHtml}
                <input type="hidden" name="items[${idx}][item_name]" value="${escapeHtml(name)}">
                <input type="hidden" name="items[${idx}][description]" value="${escapeHtml(desc)}">
                <input type="hidden" name="items[${idx}][width]" value="${escapeHtml(width)}">
                <input type="hidden" name="items[${idx}][height]" value="${escapeHtml(height)}">
                <input type="hidden" name="items[${idx}][quantity]" value="${qty}">
                <input type="hidden" name="items[${idx}][unit]" value="${escapeHtml(unit)}">
                <input type="hidden" name="items[${idx}][rate]" value="${rate}">
            </td>
            <td class="text-end">${qty.toFixed(2)}</td>
            <td>${escapeHtml(unit)}</td>
            <td class="text-end">${rate.toFixed(2)}</td>
            <td class="text-end fw-bold text-primary">${amt.toFixed(2)}</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger border-0 remove-added-row" title="Remove">
                    <i class="bx bx-trash"></i>
                </button>
            </td>
        `;

        // Attach uploaded files to a hidden file input inside this table row
        if (entryImages.files && entryImages.files.length > 0) {
            const hiddenFileInput = document.createElement('input');
            hiddenFileInput.type = 'file';
            hiddenFileInput.name = `items[${idx}][images][]`;
            hiddenFileInput.multiple = true;
            hiddenFileInput.className = 'd-none';
            const dt = new DataTransfer();
            Array.from(entryImages.files).forEach(f => dt.items.add(f));
            hiddenFileInput.files = dt.files;
            tr.querySelector('td:nth-child(2)').appendChild(hiddenFileInput);
        }

        tbody.appendChild(tr);

        // Reset entry inputs for next item
        entryName.value = '';
        entryDesc.value = '';
        entryWidth.value = '';
        entryHeight.value = '';
        entryQty.value = '1';
        entryRate.value = '0';
        entryAmount.value = '0.00';
        entryImages.value = '';
        entryPreview.innerHTML = '';
        entryPreviewDataUrls = [];

        recalcTotals();
        entryName.focus();
        return true;
    }

    addBtn.addEventListener('click', function () {
        addEntryToTable(true);
    });

    tbody.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-added-row');
        if (!btn) return;
        btn.closest('tr.added-item-row').remove();
        recalcTotals();
    });

    if (formEl) {
        formEl.addEventListener('submit', function (e) {
            if (entryName.value.trim() !== '') {
                addEntryToTable(false);
            }
            if (tbody.querySelectorAll('tr.added-item-row').length === 0) {
                e.preventDefault();
                entryName.focus();
                if (typeof setFlesh === 'function') setFlesh('error', 'Please add at least one item to the table');
            }
        });
    }

    discountRadios.forEach(function (radio) {
        radio.addEventListener('change', recalcTotals);
    });
    taxInput.addEventListener('input', recalcTotals);

    updateEntryCalc();
    recalcTotals();
});
</script>
@endsection
