@extends('admin.layouts.login_layout')
@section('content')

<div class="auth-split-wrapper">
    <!-- Left 60%: Brand Showcase -->
    <div class="auth-split-left">
        <div class="position-relative" style="z-index: 1;">
            <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-3 text-decoration-none text-white">
                <span class="d-inline-flex align-items-center justify-content-center rounded-4 overflow-hidden bg-white shadow" style="width: 52px; height: 52px;">
                    <img src="{{ asset('assets/admin/img/dkaluminium-logo.jpg') }}" alt="{{ config('app.name') }} Logo" style="width: 100%; height: 100%; object-fit: cover;" />
                </span>
                <span>
                    <span class="d-block fs-4 fw-bold lh-1">{{ config('app.name') }}</span>
                    <small class="opacity-75">Architectural Aluminium Solutions</small>
                </span>
            </a>
        </div>

        <div class="position-relative my-auto py-4" style="z-index: 1; max-width: 560px;">
            <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.25); letter-spacing: 0.5px;">
                ADMIN MANAGEMENT PORTAL
            </span>
            <h1 class="display-5 fw-bold text-white mb-3 lh-sm">
                Streamline Quotations, Clients &amp; Follow-Ups.
            </h1>
            <p class="fs-5 text-white opacity-75 mb-4">
                Manage custom aluminium profiles, generate instant PDF quotations, track customer follow-ups, and monitor business reports from one unified workspace.
            </p>

            <div class="row g-3 mt-2">
                <div class="col-sm-4">
                    <div class="auth-feature-pill h-100">
                        <i class="bx bx-file fs-3 mb-2 d-block"></i>
                        <div class="fw-semibold">Quotations</div>
                        <small class="opacity-75">Instant PDF &amp; MRP</small>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="auth-feature-pill h-100">
                        <i class="bx bx-group fs-3 mb-2 d-block"></i>
                        <div class="fw-semibold">Customers</div>
                        <small class="opacity-75">Leads &amp; history</small>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="auth-feature-pill h-100">
                        <i class="bx bx-bar-chart-alt-2 fs-3 mb-2 d-block"></i>
                        <div class="fw-semibold">Reports</div>
                        <small class="opacity-75">Live analytics</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="position-relative d-flex align-items-center justify-content-between small opacity-75" style="z-index: 1;">
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
            <span>Admin v2.0</span>
        </div>
    </div>

    <!-- Right 40%: Sign In Form -->
    <div class="auth-split-right">
        <div class="auth-split-form-box">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="d-inline-flex align-items-center justify-content-center rounded-4 overflow-hidden bg-white shadow-sm border" style="width: 48px; height: 48px;">
                    <img src="{{ asset('assets/admin/img/dkaluminium-logo.jpg') }}" alt="{{ config('app.name') }} Logo" style="width: 100%; height: 100%; object-fit: cover;" />
                </span>
                <div>
                    <h4 class="mb-0 fw-bold text-dark">Welcome back</h4>
                    <p class="text-muted mb-0 small">Sign in to your {{ config('app.name') }} account</p>
                </div>
            </div>

            <form action="{{ route('admin.login.post') }}" class="mb-3" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small text-uppercase text-muted">Email Address</label>
                    <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@dkaluminium.com"
                        autocomplete="email"
                        autofocus
                        required
                    />
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4 form-password-toggle">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label fw-semibold small text-uppercase text-muted mb-0" for="password">Password</label>
                        <a href="{{ route('admin.forget.password.get') }}" class="small fw-medium text-decoration-none" style="color: #A05AFF;">
                            Forgot Password?
                        </a>
                    </div>
                    <div class="input-group input-group-merge">
                        <input
                            type="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            name="password"
                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                            aria-describedby="password"
                            autocomplete="current-password"
                            required
                        />
                        <span class="input-group-text cursor-pointer" id="toggle-password" title="Show/Hide Password">
                            <i class="bx bx-hide"></i>
                        </span>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary w-100 py-2 d-flex align-items-center justify-content-center gap-2" type="submit">
                    <span>Sign In</span>
                    <i class="bx bx-right-arrow-alt fs-5"></i>
                </button>
            </form>

            <div class="text-center pt-3 border-top border-light">
                <a href="{{ route('home') }}" class="small text-muted text-decoration-none d-inline-flex align-items-center gap-1">
                    <i class="bx bx-arrow-back"></i> Back to Website
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
