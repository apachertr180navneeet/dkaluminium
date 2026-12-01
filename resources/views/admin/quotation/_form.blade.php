@php
    $isEdit = isset($quotation);
    $existingItems = old('items', $isEdit ? $quotation->items->toArray() : [
        [
            'series' => '',
            'location' => '',
            'design_name' => '',
            'width' => '',
            'height' => '',
            'glazing' => '',
            'profile_color' => '',
            'mesh_type' => '',
            'track' => '',
            'track_ri' => '',
            'sliding_sash' => '',
            'sliding_sash_ri' => '',
            'flyscreen_sash' => '',
            'ai_rail' => '',
            'accessories_type' => '',
            'handle_type' => '',
            'handle_color' => '',
            'roller' => '',
            'outer' => '',
            'outer_ai' => '',
            'quantity' => 1,
            'unit' => 'Sq.Ft',
            'rate' => 0,
        ],
    ]);

    $detailFields = [
        ['key' => 'series', 'label' => 'Series', 'placeholder' => 'e.g. 27mm / 40mm'],
        ['key' => 'location', 'label' => 'Location', 'placeholder' => 'e.g. Living Room'],
        ['key' => 'design_name', 'label' => 'Design Name *', 'placeholder' => 'e.g. 3-Track Sliding', 'required' => true],
        ['key' => 'size', 'label' => 'Size (Width * Height)', 'type' => 'size'],
        ['key' => 'glazing', 'label' => 'Glazing', 'placeholder' => 'e.g. 5mm Clear Toughened'],
        ['key' => 'profile_color', 'label' => 'Profile Color', 'placeholder' => 'e.g. Anodized Black'],
        ['key' => 'mesh_type', 'label' => 'Mesh Type', 'placeholder' => 'e.g. SS 304'],
        ['key' => 'track', 'label' => 'Track', 'placeholder' => 'e.g. 3 Track'],
        ['key' => 'track_ri', 'label' => 'Track RI', 'placeholder' => 'Track RI'],
        ['key' => 'sliding_sash', 'label' => 'Sliding Sash', 'placeholder' => 'Sliding Sash'],
        ['key' => 'sliding_sash_ri', 'label' => 'Sliding Sash RI', 'placeholder' => 'Sliding Sash RI'],
        ['key' => 'flyscreen_sash', 'label' => 'Flyscreen Sash', 'placeholder' => 'Flyscreen Sash'],
        ['key' => 'ai_rail', 'label' => 'AI Rail', 'placeholder' => 'AI Rail'],
        ['key' => 'accessories_type', 'label' => 'Accessories Type', 'placeholder' => 'e.g. Standard'],
        ['key' => 'handle_type', 'label' => 'Handle Type', 'placeholder' => 'e.g. D-Handle'],
        ['key' => 'handle_color', 'label' => 'Handle Color', 'placeholder' => 'e.g. Matt Black'],
        ['key' => 'roller', 'label' => 'Roller', 'placeholder' => 'e.g. Heavy Duty'],
        ['key' => 'outer', 'label' => 'Outer', 'placeholder' => 'Outer'],
        ['key' => 'outer_ai', 'label' => 'Outer AI', 'placeholder' => 'Outer AI'],
    ];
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

        <!-- Detail Fields / Line Items -->
        <div class="card qt-card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="qt-section-icon"><i class="bx bx-list-ul"></i></span>
                    <div>
                        <h6 class="mb-0 fw-bold">Detail Fields &amp; Line Items</h6>
                        <small class="text-muted fw-normal">Profile specifications, dimensions, hardware &amp; pricing</small>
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
                            @foreach($detailFields as $field)
                                @if(($field['type'] ?? 'text') === 'size')
                                    <div class="col-sm-6 col-md-4 col-lg-3">
                                        <label class="form-label">{{ $field['label'] }}</label>
                                        <div class="input-group input-group-sm">
                                            <input type="text" name="items[{{ $idx }}][width]" class="form-control" placeholder="W" value="{{ $item['width'] ?? '' }}">
                                            <span class="input-group-text bg-white border-0 px-1 fw-bold">*</span>
                                            <input type="text" name="items[{{ $idx }}][height]" class="form-control" placeholder="H" value="{{ $item['height'] ?? '' }}">
                                        </div>
                                    </div>
                                @else
                                    <div class="col-sm-6 col-md-4 col-lg-3">
                                        <label class="form-label">{{ $field['label'] }}</label>
                                        <input
                                            type="text"
                                            name="items[{{ $idx }}][{{ $field['key'] }}]"
                                            class="form-control"
                                            placeholder="{{ $field['placeholder'] }}"
                                            value="{{ $item[$field['key']] ?? '' }}"
                                            @if(!empty($field['required'])) required @endif
                                        >
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="row g-2 pt-2 border-top align-items-end">
                            <div class="col-6 col-sm-3">
                                <label class="form-label">Quantity *</label>
                                <input type="number" step="0.01" min="0.01" name="items[{{ $idx }}][quantity]" class="form-control item-qty" value="{{ $item['quantity'] ?? 1 }}" required>
                            </div>
                            <div class="col-6 col-sm-3">
                                <label class="form-label">Unit</label>
                                <input type="text" name="items[{{ $idx }}][unit]" class="form-control" value="{{ $item['unit'] ?? 'Sq.Ft' }}">
                            </div>
                            <div class="col-6 col-sm-3">
                                <label class="form-label">Rate (₹) *</label>
                                <input type="number" step="0.01" min="0" name="items[{{ $idx }}][rate]" class="form-control item-rate" value="{{ $item['rate'] ?? 0 }}" required>
                            </div>
                            <div class="col-6 col-sm-3 text-sm-end">
                                <label class="form-label d-block">Amount</label>
                                <div class="fw-bold fs-6 text-primary py-1 item-amount-text">₹{{ number_format((float) (($item['quantity'] ?? 1) * ($item['rate'] ?? 0)), 2) }}</div>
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
                    <label class="form-label small fw-semibold text-muted text-uppercase mb-1">Discount (₹)</label>
                    <input type="number" step="0.01" min="0" name="discount_amount" id="discount-input" class="form-control" value="{{ old('discount_amount', $isEdit ? $quotation->discount_amount : 0) }}">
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
    const discountInput = document.getElementById('discount-input');
    const taxInput = document.getElementById('tax-input');
    const detailFields = @json($detailFields);
    let nextIndex = container.querySelectorAll('.item-row').length;

    function formatInr(num) {
        return '₹' + num.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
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
            row.querySelector('.item-amount-text').textContent = formatInr(amount);
            subtotal += amount;
        });
        const discount = parseFloat(discountInput.value) || 0;
        const tax = parseFloat(taxInput.value) || 0;
        const total = Math.max(0, subtotal - discount + tax);

        document.getElementById('summary-subtotal').textContent = formatInr(subtotal);
        document.getElementById('summary-total').textContent = formatInr(total);
    }

    function buildFieldsHtml(idx) {
        return detailFields.map(function (field) {
            if (field.type === 'size') {
                return `
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <label class="form-label">${field.label}</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="items[${idx}][width]" class="form-control" placeholder="W">
                            <span class="input-group-text bg-white border-0 px-1 fw-bold">*</span>
                            <input type="text" name="items[${idx}][height]" class="form-control" placeholder="H">
                        </div>
                    </div>
                `;
            }
            const req = field.required ? 'required' : '';
            return `
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <label class="form-label">${field.label}</label>
                    <input type="text" name="items[${idx}][${field.key}]" class="form-control" placeholder="${field.placeholder || ''}" ${req}>
                </div>
            `;
        }).join('');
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
            <div class="row g-2 mb-3">${buildFieldsHtml(nextIndex)}</div>
            <div class="row g-2 pt-2 border-top align-items-end">
                <div class="col-6 col-sm-3">
                    <label class="form-label">Quantity *</label>
                    <input type="number" step="0.01" min="0.01" name="items[${nextIndex}][quantity]" class="form-control item-qty" value="1" required>
                </div>
                <div class="col-6 col-sm-3">
                    <label class="form-label">Unit</label>
                    <input type="text" name="items[${nextIndex}][unit]" class="form-control" value="Sq.Ft">
                </div>
                <div class="col-6 col-sm-3">
                    <label class="form-label">Rate (₹) *</label>
                    <input type="number" step="0.01" min="0" name="items[${nextIndex}][rate]" class="form-control item-rate" value="0" required>
                </div>
                <div class="col-6 col-sm-3 text-sm-end">
                    <label class="form-label d-block">Amount</label>
                    <div class="fw-bold fs-6 text-primary py-1 item-amount-text">₹0.00</div>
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

    container.addEventListener('input', recalc);
    discountInput.addEventListener('input', recalc);
    taxInput.addEventListener('input', recalc);
    recalc();
});
</script>
@endsection
