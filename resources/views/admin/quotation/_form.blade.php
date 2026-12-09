@php
    $isEdit = isset($quotation);
    $discountPercent = (float) ($companyDiscountPercent ?? \App\Models\CompanySetting::value('discount_amount') ?? 0);
    $gstPercent = (float) ($companyGstPercent ?? \App\Models\CompanySetting::value('gst_percentage') ?? 0);
    $applyDiscount = old('apply_discount', ($isEdit && (float) $quotation->discount_amount > 0) ? '1' : '0');
    $existingItems = old('items', $isEdit ? $quotation->items->toArray() : []);

    $specFields = [
        ['key' => 'series', 'label' => 'Series', 'placeholder' => 'e.g. 27mm / 40mm'],
        ['key' => 'location', 'label' => 'Location', 'placeholder' => 'e.g. Living Room'],
        ['key' => 'design_name', 'label' => 'Design Name *', 'placeholder' => 'e.g. 3-Track Sliding', 'required' => true],
        ['key' => 'size', 'label' => 'Size (Width * Height mm)', 'type' => 'size'],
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
    .qt-compact-card .card-header {
        padding: 0.85rem 1.25rem 0.45rem 1.25rem !important;
    }
    .qt-compact-card .card-body {
        padding: 0.65rem 1.25rem 0.9rem 1.25rem !important;
    }
    .qt-compact-card .form-control,
    .qt-compact-card .form-select {
        padding: 0.45rem 0.75rem !important;
        font-size: 0.875rem;
    }
    .qt-compact-card .form-label {
        margin-bottom: 0.2rem !important;
        font-size: 0.72rem;
    }
    .qt-item-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 0.9rem 1rem;
        margin-bottom: 0.9rem;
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
        vertical-align: top;
        border-color: #f1f5f9;
        font-size: 0.85rem;
    }
    .qt-summary-card {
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
    @media (min-width: 992px) {
        .qt-images-col {
            flex: 0 0 auto !important;
            width: 50% !important;
        }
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

<div class="row g-3">
    <!-- Top 2 Columns: Quotation Details & Customer Information -->
    <div class="col-lg-6">
        <div class="card qt-card qt-compact-card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <span class="qt-section-icon"><i class="bx bx-file"></i></span>
                <div>
                    <h6 class="mb-0 fw-bold">Quotation Details</h6>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold text-muted text-uppercase">Quotation # <span class="text-danger">*</span></label>
                        <input type="text" name="quotation_number" class="form-control fw-semibold" value="{{ old('quotation_number', $isEdit ? $quotation->quotation_number : $nextNumber) }}" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold text-muted text-uppercase">Date <span class="text-danger">*</span></label>
                        <input type="date" name="quotation_date" class="form-control" value="{{ old('quotation_date', $isEdit ? $quotation->quotation_date?->format('Y-m-d') : date('Y-m-d')) }}" required>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card qt-card qt-compact-card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <span class="qt-section-icon"><i class="bx bx-user"></i></span>
                <div>
                    <h6 class="mb-0 fw-bold">Customer Information</h6>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-muted text-uppercase">Customer Name <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control" placeholder="e.g. Rajesh Sharma" value="{{ old('customer_name', $isEdit ? $quotation->customer_name : '') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-muted text-uppercase">Phone Number</label>
                        <input type="text" name="customer_phone" class="form-control" placeholder="+91 98765 43210" value="{{ old('customer_phone', $isEdit ? $quotation->customer_phone : '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-muted text-uppercase">Email Address</label>
                        <input type="email" name="customer_email" class="form-control" placeholder="client@example.com" value="{{ old('customer_email', $isEdit ? $quotation->customer_email : '') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-muted text-uppercase">Site / Billing Address</label>
                        <textarea name="customer_address" rows="1" class="form-control" placeholder="Street, city, state, PIN...">{{ old('customer_address', $isEdit ? $quotation->customer_address : '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Width: Line Items Entry + Table -->
    <div class="col-12">
        <div class="card qt-card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 pb-1">
                <div class="d-flex align-items-center gap-2">
                    <span class="qt-section-icon"><i class="bx bx-list-ul"></i></span>
                    <div>
                        <h6 class="mb-0 fw-bold">Line Items &amp; Specifications</h6>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="cancel-edit-item" class="btn btn-sm btn-outline-secondary d-none">
                        Cancel
                    </button>
                    <button type="button" id="add-item-to-table" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1">
                        <i class="bx bx-plus"></i> <span id="add-item-btn-label">Add Item</span>
                    </button>
                </div>
            </div>
            <div class="card-body pt-2">
                <!-- Single Item Entry Box -->
                <div class="qt-item-box" id="item-entry-box">
                    <!-- Row 1: 4 columns (Series, Location, Design Name, Size) -->
                    <div class="row g-2 mb-2">
                        @foreach(array_slice($specFields, 0, 4) as $field)
                            @if(($field['type'] ?? 'text') === 'size')
                                <div class="col-sm-6 col-lg-3">
                                    <label class="form-label">{{ $field['label'] }}</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" min="0" id="entry-width" class="form-control" placeholder="W">
                                        <span class="input-group-text bg-white border-0 px-1 fw-bold">*</span>
                                        <input type="number" step="0.01" min="0" id="entry-height" class="form-control" placeholder="H">
                                    </div>
                                </div>
                            @else
                                <div class="col-sm-6 col-lg-3">
                                    <label class="form-label">{{ $field['label'] }}</label>
                                    <input
                                        type="text"
                                        id="entry-{{ $field['key'] }}"
                                        class="form-control entry-spec-input"
                                        data-key="{{ $field['key'] }}"
                                        data-label="{{ str_replace(' *', '', $field['label']) }}"
                                        placeholder="{{ $field['placeholder'] }}"
                                    >
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Remaining 15 fields + Product Images right after Outer AI -->
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-6 g-2 mb-3 align-items-start">
                        @foreach(array_slice($specFields, 4) as $field)
                            <div class="col">
                                <label class="form-label">{{ $field['label'] }}</label>
                                <input
                                    type="text"
                                    id="entry-{{ $field['key'] }}"
                                    class="form-control entry-spec-input"
                                    data-key="{{ $field['key'] }}"
                                    data-label="{{ str_replace(' *', '', $field['label']) }}"
                                    placeholder="{{ $field['placeholder'] }}"
                                >
                            </div>
                        @endforeach
                        <div class="col-12 qt-images-col">
                            <label class="form-label">Product Images (Multiple)</label>
                            <input type="file" id="entry-images" class="form-control" multiple accept="image/*">
                            <div class="d-flex flex-wrap gap-2 mt-2" id="entry-images-preview"></div>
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
                </div>

                <!-- Added Items Table -->
                <div class="table-responsive">
                    <table class="table table-hover qt-items-table align-middle mb-0" id="added-items-table">
                        <thead>
                            <tr>
                                <th style="width: 40px;">#</th>
                                <th style="min-width: 110px;">Images</th>
                                <th style="min-width: 240px;">Design &amp; Specifications</th>
                                <th class="text-end" style="width: 85px;">Qty</th>
                                <th style="width: 65px;">Unit</th>
                                <th class="text-end" style="width: 95px;">Rate (₹)</th>
                                <th class="text-end" style="width: 105px;">Amount (₹)</th>
                                <th class="text-center" style="width: 95px;">Action</th>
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
                                        <div class="fw-semibold text-dark">{{ $item['design_name'] ?? $item['item_name'] ?? '' }}</div>
                                        @if(!empty($item['width']) || !empty($item['height']))
                                            <small class="text-primary d-block">Size: {{ $item['width'] ?? 0 }} mm × {{ $item['height'] ?? 0 }} mm</small>
                                        @endif
                                        <div class="small text-muted mt-1">
                                            @foreach($specFields as $f)
                                                @if(($f['key'] ?? '') !== 'size' && ($f['key'] ?? '') !== 'design_name' && !empty($item[$f['key']]))
                                                    <span class="me-2"><strong>{{ $f['label'] }}:</strong> {{ $item[$f['key']] }}</span>
                                                @endif
                                            @endforeach
                                        </div>
                                        @foreach($specFields as $f)
                                            @if(($f['key'] ?? '') !== 'size')
                                                <input type="hidden" name="items[{{ $idx }}][{{ $f['key'] }}]" value="{{ $item[$f['key']] ?? '' }}">
                                            @endif
                                        @endforeach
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
                                    <td class="text-center text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-primary border-0 edit-added-row" title="Edit">
                                            <i class="bx bx-edit"></i>
                                        </button>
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

    <!-- Bottom: Quotation Summary & Notes (Full Width) -->
    <div class="col-12">
        <div class="card qt-card qt-summary-card">
            <div class="qt-summary-accent"></div>
            <div class="card-header pb-2">
                <h6 class="mb-0 fw-bold">Quotation Summary</h6>
            </div>
            <div class="card-body pt-3">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-7">
                        <label class="form-label small fw-semibold text-muted text-uppercase mb-1">Notes / Terms</label>
                        <textarea name="notes" rows="5" class="form-control" placeholder="Delivery timeline, payment terms, warranty...">{{ old('notes', $isEdit ? $quotation->notes : '') }}</textarea>
                    </div>
                    <div class="col-lg-5">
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
                            <label class="form-label small fw-semibold text-muted text-uppercase mb-1">
                                Tax / GST ({{ rtrim(rtrim(number_format($gstPercent, 2), '0'), '.') }}% from Settings)
                            </label>
                            <input type="number" step="0.01" min="0" name="tax_amount" id="tax-input" class="form-control bg-light fw-semibold" value="{{ old('tax_amount', $isEdit ? $quotation->tax_amount : 0) }}" readonly>
                        </div>

                        <div class="qt-total-box d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold text-dark">Grand Total</span>
                            <span class="fw-bold fs-4 text-primary" id="summary-total">₹0.00</span>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ $isEdit ? route('admin.quotations.show', $quotation->id) : route('admin.quotations.index') }}" class="btn btn-outline-secondary py-2 flex-fill" style="border-radius: 12px;">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary py-2 flex-fill d-flex align-items-center justify-content-center gap-2">
                                <i class="bx bx-check-circle fs-5"></i>
                                <span>{{ $isEdit ? 'Update Quotation' : 'Save Quotation' }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const entryDesignName = document.getElementById('entry-design_name');
    const entryWidth = document.getElementById('entry-width');
    const entryHeight = document.getElementById('entry-height');
    const entryQty = document.getElementById('entry-quantity');
    const entryUnit = document.getElementById('entry-unit');
    const entryRate = document.getElementById('entry-rate');
    const entryAmount = document.getElementById('entry-amount');
    const entryImages = document.getElementById('entry-images');
    const entryPreview = document.getElementById('entry-images-preview');
    const specInputs = document.querySelectorAll('.entry-spec-input');
    const addBtn = document.getElementById('add-item-to-table');
    const addBtnLabel = document.getElementById('add-item-btn-label');
    const cancelEditBtn = document.getElementById('cancel-edit-item');
    const entryBox = document.getElementById('item-entry-box');

    const tbody = document.getElementById('added-items-tbody');
    const discountRadios = document.querySelectorAll('.apply-discount-radio');
    const discountPercent = {{ $discountPercent }};
    const gstPercent = {{ $gstPercent }};
    const taxInput = document.getElementById('tax-input');
    const formEl = tbody.closest('form');

    let nextIndex = tbody.querySelectorAll('tr.added-item-row').length;
    let entryPreviewDataUrls = [];
    let editingRow = null;
    let editingExistingImages = [];
    let editingAttachedFiles = [];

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
        const taxable = Math.max(0, subtotal - discount);
        const tax = gstPercent > 0
            ? Math.round(((taxable * gstPercent) / 100) * 100) / 100
            : 0;
        taxInput.value = tax.toFixed(2);
        const total = Math.max(0, taxable + tax);

        document.getElementById('summary-subtotal').textContent = formatInr(subtotal);
        document.getElementById('summary-discount').textContent = '- ' + formatInr(discount);
        document.getElementById('summary-total').textContent = formatInr(total);
    }

    entryWidth.addEventListener('input', updateEntryCalc);
    entryHeight.addEventListener('input', updateEntryCalc);
    entryQty.addEventListener('input', updateEntryCalc);
    entryRate.addEventListener('input', updateEntryCalc);

    function renderEntryPreviews() {
        entryPreview.innerHTML = '';
        editingExistingImages.forEach(function (img, idx) {
            const wrap = document.createElement('span');
            wrap.className = 'qt-thumb-wrap';
            wrap.innerHTML = `<img src="${escapeHtml(img.url)}" alt="Existing"><button type="button" class="btn btn-danger btn-sm p-0 position-absolute top-0 end-0 remove-entry-existing" data-idx="${idx}" style="width:18px;height:18px;line-height:1;font-size:11px;">&times;</button>`;
            entryPreview.appendChild(wrap);
        });
        entryPreviewDataUrls.filter(Boolean).forEach(function (src) {
            const wrap = document.createElement('span');
            wrap.className = 'qt-thumb-wrap';
            wrap.innerHTML = `<img src="${src}" alt="Preview">`;
            entryPreview.appendChild(wrap);
        });
    }

    function resetEntryForm() {
        specInputs.forEach(function (inp) { inp.value = ''; });
        entryWidth.value = '';
        entryHeight.value = '';
        entryQty.value = '1';
        entryRate.value = '0';
        entryAmount.value = '0.00';
        entryImages.value = '';
        entryPreviewDataUrls = [];
        editingExistingImages = [];
        editingAttachedFiles = [];
        editingRow = null;
        if (addBtnLabel) addBtnLabel.textContent = 'Add Item';
        if (cancelEditBtn) cancelEditBtn.classList.add('d-none');
        renderEntryPreviews();
    }

    entryImages.addEventListener('change', function () {
        entryPreviewDataUrls = [];
        editingAttachedFiles = Array.from(entryImages.files || []);
        if (editingAttachedFiles.length === 0) {
            renderEntryPreviews();
            return;
        }
        editingAttachedFiles.forEach(function (file, i) {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                entryPreviewDataUrls[i] = ev.target.result;
                renderEntryPreviews();
            };
            reader.readAsDataURL(file);
        });
    });

    entryPreview.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-entry-existing');
        if (!btn) return;
        const removeIdx = parseInt(btn.dataset.idx, 10);
        editingExistingImages.splice(removeIdx, 1);
        renderEntryPreviews();
    });

    function addEntryToTable(showAlertIfEmpty) {
        const designName = entryDesignName ? entryDesignName.value.trim() : '';
        if (!designName) {
            if (showAlertIfEmpty && entryDesignName) {
                entryDesignName.focus();
                if (typeof setFlesh === 'function') setFlesh('error', 'Please enter Design Name');
            }
            return false;
        }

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

        const isUpdating = editingRow !== null;
        const idx = isUpdating ? (parseInt(editingRow.dataset.index, 10) || nextIndex++) : nextIndex++;
        const tr = isUpdating ? editingRow : document.createElement('tr');
        tr.className = 'added-item-row';
        tr.dataset.amount = amt.toFixed(2);
        tr.dataset.index = idx;

        let thumbsHtml = '';
        let existingInputsHtml = '';
        editingExistingImages.forEach(function (img) {
            thumbsHtml += `<span class="qt-thumb-wrap"><img src="${escapeHtml(img.url)}" alt="Product"></span>`;
            existingInputsHtml += `<input type="hidden" name="items[${idx}][existing_images][]" value="${escapeHtml(img.path)}">`;
        });
        entryPreviewDataUrls.filter(Boolean).forEach(function (src) {
            thumbsHtml += `<span class="qt-thumb-wrap"><img src="${src}" alt="Product"></span>`;
        });
        if (!thumbsHtml) {
            thumbsHtml = '<span class="text-muted small">—</span>';
        }

        const sizeHtml = (width || height)
            ? `<small class="text-primary d-block">Size: ${escapeHtml(width || '0')} mm × ${escapeHtml(height || '0')} mm</small>`
            : '';

        let specSummaryHtml = '';
        let hiddenSpecsHtml = '';
        specInputs.forEach(function (inp) {
            const key = inp.dataset.key;
            const label = inp.dataset.label;
            const val = inp.value.trim();
            hiddenSpecsHtml += `<input type="hidden" name="items[${idx}][${key}]" value="${escapeHtml(val)}">`;
            if (val && key !== 'design_name') {
                specSummaryHtml += `<span class="me-2"><strong>${escapeHtml(label)}:</strong> ${escapeHtml(val)}</span>`;
            }
        });

        tr.innerHTML = `
            <td class="row-num fw-bold"></td>
            <td><div class="d-flex flex-wrap gap-1">${thumbsHtml}</div>${existingInputsHtml}</td>
            <td>
                <div class="fw-semibold text-dark">${escapeHtml(designName)}</div>
                ${sizeHtml}
                <div class="small text-muted mt-1">${specSummaryHtml}</div>
                ${hiddenSpecsHtml}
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
            <td class="text-center text-nowrap">
                <button type="button" class="btn btn-sm btn-outline-primary border-0 edit-added-row" title="Edit">
                    <i class="bx bx-edit"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger border-0 remove-added-row" title="Remove">
                    <i class="bx bx-trash"></i>
                </button>
            </td>
        `;

        const filesToAttach = (entryImages.files && entryImages.files.length > 0)
            ? Array.from(entryImages.files)
            : editingAttachedFiles;

        if (filesToAttach.length > 0) {
            const hiddenFileInput = document.createElement('input');
            hiddenFileInput.type = 'file';
            hiddenFileInput.name = `items[${idx}][images][]`;
            hiddenFileInput.multiple = true;
            hiddenFileInput.className = 'd-none';
            const dt = new DataTransfer();
            filesToAttach.forEach(f => dt.items.add(f));
            hiddenFileInput.files = dt.files;
            tr.querySelector('td:nth-child(2)').appendChild(hiddenFileInput);
        }

        if (!isUpdating) {
            tbody.appendChild(tr);
        }

        resetEntryForm();
        recalcTotals();
        if (entryDesignName) entryDesignName.focus();
        return true;
    }

    addBtn.addEventListener('click', function () {
        addEntryToTable(true);
    });

    if (cancelEditBtn) {
        cancelEditBtn.addEventListener('click', function () {
            resetEntryForm();
        });
    }

    tbody.addEventListener('click', function (e) {
        const editBtn = e.target.closest('.edit-added-row');
        if (editBtn) {
            const row = editBtn.closest('tr.added-item-row');
            if (!row) return;

            editingRow = row;
            if (!row.dataset.index) {
                const anyInput = row.querySelector('input[name^="items["]');
                const m = anyInput ? anyInput.name.match(/items\[(\d+)\]/) : null;
                row.dataset.index = m ? m[1] : (nextIndex++);
            }

            specInputs.forEach(function (inp) {
                const hidden = row.querySelector(`input[name$="[${inp.dataset.key}]"]`);
                inp.value = hidden ? hidden.value : '';
            });

            const wHidden = row.querySelector('input[name$="[width]"]');
            const hHidden = row.querySelector('input[name$="[height]"]');
            const qHidden = row.querySelector('input[name$="[quantity]"]');
            const rHidden = row.querySelector('input[name$="[rate]"]');

            entryWidth.value = wHidden ? wHidden.value : '';
            entryHeight.value = hHidden ? hHidden.value : '';
            entryQty.value = qHidden ? qHidden.value : '1';
            entryRate.value = rHidden ? rHidden.value : '0';
            updateEntryCalc();

            // Load existing images & attached files for preview
            editingExistingImages = [];
            row.querySelectorAll('input[name$="[existing_images][]"]').forEach(function (inp) {
                const imgEl = row.querySelector(`img[src*="${inp.value}"]`);
                editingExistingImages.push({
                    path: inp.value,
                    url: imgEl ? imgEl.src : '/' + inp.value
                });
            });

            const fileInput = row.querySelector('input[type="file"]');
            editingAttachedFiles = (fileInput && fileInput.files) ? Array.from(fileInput.files) : [];
            entryImages.value = '';
            entryPreviewDataUrls = [];

            if (editingAttachedFiles.length > 0) {
                editingAttachedFiles.forEach(function (file, i) {
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        entryPreviewDataUrls[i] = ev.target.result;
                        renderEntryPreviews();
                    };
                    reader.readAsDataURL(file);
                });
            } else {
                renderEntryPreviews();
            }

            if (addBtnLabel) addBtnLabel.textContent = 'Update Item';
            if (cancelEditBtn) cancelEditBtn.classList.remove('d-none');
            if (entryBox) entryBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (entryDesignName) entryDesignName.focus();
            return;
        }

        const btn = e.target.closest('.remove-added-row');
        if (!btn) return;
        const row = btn.closest('tr.added-item-row');
        if (editingRow === row) {
            resetEntryForm();
        }
        row.remove();
        recalcTotals();
    });

    if (formEl) {
        formEl.addEventListener('submit', function (e) {
            if (entryDesignName && entryDesignName.value.trim() !== '') {
                addEntryToTable(false);
            }
            if (tbody.querySelectorAll('tr.added-item-row').length === 0) {
                e.preventDefault();
                if (entryDesignName) entryDesignName.focus();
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
