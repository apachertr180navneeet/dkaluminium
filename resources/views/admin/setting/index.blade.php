@extends('admin.layouts.app')

@section('style')
<style>
    .st-section-icon {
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
    .st-card {
        border-radius: 20px !important;
        border: 1px solid rgba(226, 232, 240, 0.8) !important;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04) !important;
    }
    .st-card:hover {
        transform: none !important;
    }
    .st-card .card-header {
        padding: 1rem 1.35rem 0.5rem 1.35rem !important;
    }
    .st-card .card-body {
        padding: 0.75rem 1.35rem 1.25rem 1.35rem !important;
    }
    .st-card .form-label {
        font-size: 0.72rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .st-card .form-control {
        padding: 0.55rem 0.85rem !important;
        border-radius: 10px !important;
        font-size: 0.875rem;
    }
    .st-upload-box {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        padding: 0.85rem;
        height: 100%;
    }
    .logo-preview {
        max-height: 72px;
        max-width: 100%;
        object-fit: contain;
        margin-top: 10px;
        border: 1px solid #e2e8f0;
        padding: 4px;
        border-radius: 10px;
        background: #ffffff;
    }
    .ck-editor__editable_inline {
        min-height: 280px !important;
    }
</style>
@endsection

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Company Settings</h4>
            <p class="text-muted mb-0 small">Configure company profile, tax &amp; discount defaults, branding, and quotation terms</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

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
            <!-- Top Left: Company Profile & Contact -->
            <div class="col-lg-6">
                <div class="card st-card h-100">
                    <div class="card-header d-flex align-items-center gap-2">
                        <span class="st-section-icon"><i class="bx bx-buildings"></i></span>
                        <div>
                            <h6 class="mb-0 fw-bold">Company Profile &amp; Contact</h6>
                            <small class="text-muted fw-normal">Business name, tagline, and contact info</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $setting->company_name ?? '') }}" required>
                                @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Slogan / Tagline</label>
                                <input type="text" name="slogan" class="form-control @error('slogan') is-invalid @enderror" value="{{ old('slogan', $setting->slogan ?? '') }}" placeholder="e.g. Architectural Aluminium Solutions">
                                @error('slogan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $setting->email ?? '') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $setting->phone ?? '') }}" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Right: Business Address -->
            <div class="col-lg-6">
                <div class="card st-card h-100">
                    <div class="card-header d-flex align-items-center gap-2">
                        <span class="st-section-icon"><i class="bx bx-map"></i></span>
                        <div>
                            <h6 class="mb-0 fw-bold">Business Address</h6>
                            <small class="text-muted fw-normal">Office &amp; factory location shown on quotations</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $setting->address ?? '') }}" placeholder="Street / Industrial Area">
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city', $setting->city ?? '') }}">
                                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state', $setting->state ?? '') }}">
                                @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <label class="form-label">Zip Code</label>
                                <input type="text" name="zip_code" class="form-control @error('zip_code') is-invalid @enderror" value="{{ old('zip_code', $setting->zip_code ?? '') }}">
                                @error('zip_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country', $setting->country ?? '') }}">
                                @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle: Tax, Discount & Branding -->
            <div class="col-12">
                <div class="card st-card">
                    <div class="card-header d-flex align-items-center gap-2">
                        <span class="st-section-icon"><i class="bx bx-receipt"></i></span>
                        <div>
                            <h6 class="mb-0 fw-bold">Tax, Discount &amp; Branding</h6>
                            <small class="text-muted fw-normal">GST, PAN, default percentages, logos, and authorized signature</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6 col-md-3">
                                <label class="form-label">GST Number</label>
                                <input type="text" name="gst_number" class="form-control @error('gst_number') is-invalid @enderror" value="{{ old('gst_number', $setting->gst_number ?? '') }}">
                                @error('gst_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <label class="form-label">GST (%)</label>
                                <input type="number" step="any" min="0" max="100" name="gst_percentage" class="form-control @error('gst_percentage') is-invalid @enderror" value="{{ old('gst_percentage', $setting->gst_percentage ?? '18.00') }}" placeholder="18.00">
                                @error('gst_percentage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <label class="form-label">PAN Number</label>
                                <input type="text" name="pan_number" class="form-control @error('pan_number') is-invalid @enderror" value="{{ old('pan_number', $setting->pan_number ?? '') }}">
                                @error('pan_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <label class="form-label">Discount (%)</label>
                                <input type="number" step="any" min="0" max="100" name="discount_amount" class="form-control @error('discount_amount') is-invalid @enderror" value="{{ old('discount_amount', $setting->discount_amount ?? '') }}" placeholder="0.00">
                                @error('discount_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="st-upload-box">
                                    <label class="form-label">Company Logo</label>
                                    <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*" onchange="if(this.files[0]){document.getElementById('logoPreview').src = window.URL.createObjectURL(this.files[0]); document.getElementById('logoPreview').style.display = 'block';}">
                                    @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    @if(!empty($setting->logo) && is_file(public_path($setting->logo)))
                                        <img src="{{ asset($setting->logo) }}" class="logo-preview" id="logoPreview" alt="Company Logo">
                                    @else
                                        <img src="" class="logo-preview" id="logoPreview" style="display:none;" alt="Company Logo">
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="st-upload-box">
                                    <label class="form-label">JG Logo</label>
                                    <input type="file" name="jg_logo" class="form-control @error('jg_logo') is-invalid @enderror" accept="image/*" onchange="if(this.files[0]){document.getElementById('jgLogoPreview').src = window.URL.createObjectURL(this.files[0]); document.getElementById('jgLogoPreview').style.display = 'block';}">
                                    @error('jg_logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    @if(!empty($setting->jg_logo) && is_file(public_path($setting->jg_logo)))
                                        <img src="{{ asset($setting->jg_logo) }}" class="logo-preview" id="jgLogoPreview" alt="JG Logo">
                                    @else
                                        <img src="" class="logo-preview" id="jgLogoPreview" style="display:none;" alt="JG Logo">
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="st-upload-box">
                                    <label class="form-label">Signature Image</label>
                                    <input type="file" name="signature" class="form-control @error('signature') is-invalid @enderror" accept="image/*" onchange="if(this.files[0]){document.getElementById('signaturePreview').src = window.URL.createObjectURL(this.files[0]); document.getElementById('signaturePreview').style.display = 'block';}">
                                    @error('signature') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    @if(!empty($setting->signature) && is_file(public_path($setting->signature)))
                                        <img src="{{ asset($setting->signature) }}" class="logo-preview" id="signaturePreview" alt="Signature">
                                    @else
                                        <img src="" class="logo-preview" id="signaturePreview" style="display:none;" alt="Signature">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom: Terms & Conditions -->
            <div class="col-12">
                <div class="card st-card">
                    <div class="card-header d-flex align-items-center gap-2">
                        <span class="st-section-icon"><i class="bx bx-file-blank"></i></span>
                        <div>
                            <h6 class="mb-0 fw-bold">Terms &amp; Conditions</h6>
                            <small class="text-muted fw-normal">Rich-text terms printed on quotation PDFs</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <textarea id="terms_conditions" name="terms_conditions" class="form-control @error('terms_conditions') is-invalid @enderror" rows="6">{{ old('terms_conditions', $setting->terms_conditions ?? '') }}</textarea>
                        @error('terms_conditions') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary px-4 py-2 d-inline-flex align-items-center gap-2">
                                <i class="bx bx-save fs-5"></i>
                                <span>Save Settings</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('script')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.querySelector('#terms_conditions');
    if (el && typeof ClassicEditor !== 'undefined') {
        ClassicEditor.create(el, {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'underline', '|',
                'bulletedList', 'numberedList', '|',
                'link', 'blockQuote', '|',
                'undo', 'redo'
            ]
        }).catch(function (error) {
            console.error(error);
        });
    }
});
</script>
@endsection
