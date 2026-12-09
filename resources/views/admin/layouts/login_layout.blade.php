<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="{{ asset('assets/admin') }}/" data-template="vertical-menu-template-free">
    <head>
        <meta charset="utf-8" />
        <title>{{ config('app.name') }} — Admin</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="ws_url" content="{{ config('app.url') }}">
        <meta name="user_id" content="{{ Auth::id() }}">
        <link rel="icon" type="image/x-icon" href="{{asset('assets/admin/img/favicon/favicon.ico')}}" />
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet"/>
        <link rel="stylesheet" href="{{asset('assets/admin/vendor/fonts/boxicons.css')}}" />
        <link rel="stylesheet" href="{{asset('assets/admin/vendor/css/core.css')}}" class="template-customizer-core-css" />
        <link rel="stylesheet" href="{{asset('assets/admin/vendor/css/theme-default.css')}}" class="template-customizer-theme-css" />
        <link rel="stylesheet" href="{{asset('assets/admin/css/demo.css')}}" />
        <link rel="stylesheet" href="{{asset('assets/admin/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
        <link rel="stylesheet" href="{{asset('assets/admin/vendor/css/pages/page-auth.css')}}" />
        <link rel="stylesheet" href="{{asset('assets/admin/css/premium.css')}}" />
        <link rel="stylesheet" href="{{asset('assets/admin/css/sweet-alert.css')}}" />
        <script src="{{asset('assets/admin/vendor/js/helpers.js')}}"></script>
        <script src="{{asset('assets/admin/js/config.js')}}"></script>
        <style>
            body.auth-premium-body {
                min-height: 100vh;
                background:
                    radial-gradient(circle at 12% 18%, rgba(160, 90, 255, 0.16) 0%, transparent 42%),
                    radial-gradient(circle at 88% 82%, rgba(27, 207, 180, 0.16) 0%, transparent 42%),
                    linear-gradient(135deg, #f5f7fb 0%, #eef2f8 100%) !important;
                overflow-x: hidden;
            }
            .authentication-wrapper.authentication-basic .authentication-inner {
                max-width: 440px;
            }
            .authentication-wrapper.authentication-basic .authentication-inner:before,
            .authentication-wrapper.authentication-basic .authentication-inner:after {
                opacity: 0.55;
                pointer-events: none;
            }
            .auth-glass-card {
                background: rgba(255, 255, 255, 0.88) !important;
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.9) !important;
                box-shadow: 0 24px 60px rgba(31, 41, 55, 0.08), 0 4px 16px rgba(160, 90, 255, 0.06) !important;
                border-radius: 24px !important;
                overflow: hidden;
            }
            .auth-glass-card:hover {
                transform: none !important;
            }
            .auth-top-accent {
                height: 5px;
                width: 100%;
                background: linear-gradient(135deg, #A05AFF 0%, #1BCFB4 100%);
            }
            .auth-brand-badge {
                width: 52px;
                height: 52px;
                border-radius: 16px;
                background: linear-gradient(135deg, #A05AFF 0%, #1BCFB4 100%);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                color: #fff;
                font-size: 1.5rem;
                box-shadow: 0 10px 24px rgba(160, 90, 255, 0.28);
            }
            .auth-glass-card .input-group-merge .form-control,
            .auth-split-form-box .input-group-merge .form-control {
                border-top-right-radius: 0 !important;
                border-bottom-right-radius: 0 !important;
                border-right: 0 !important;
            }
            .auth-glass-card .input-group-merge .input-group-text,
            .auth-split-form-box .input-group-merge .input-group-text {
                border-top-right-radius: 12px !important;
                border-bottom-right-radius: 12px !important;
                border: 1px solid #e2e8f0;
                border-left: 0;
                background: rgba(255, 255, 255, 0.9);
                color: #64748b;
                transition: all 0.2s ease;
            }
            .auth-glass-card .input-group-merge:focus-within .input-group-text,
            .auth-split-form-box .input-group-merge:focus-within .input-group-text {
                border-color: #A05AFF;
                background: #fff;
                color: #A05AFF;
            }
            .auth-glass-card .input-group-merge:focus-within .form-control,
            .auth-split-form-box .input-group-merge:focus-within .form-control {
                box-shadow: none !important;
            }
            .auth-glass-card .input-group-merge:focus-within,
            .auth-split-form-box .input-group-merge:focus-within {
                box-shadow: 0 0 0 4px rgba(160, 90, 255, 0.12);
                border-radius: 12px;
            }
            .auth-glass-card .form-control:focus,
            .auth-split-form-box .form-control:focus {
                border-color: #A05AFF !important;
                box-shadow: 0 0 0 4px rgba(160, 90, 255, 0.12) !important;
            }
            /* 60:40 Split Screen Auth Layout */
            .auth-split-wrapper {
                display: flex;
                min-height: 100vh;
                width: 100%;
            }
            .auth-split-left {
                flex: 0 0 60%;
                max-width: 60%;
                position: relative;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                padding: 3.5rem 4rem;
                color: #fff;
                background:
                    radial-gradient(circle at 15% 20%, rgba(255, 255, 255, 0.18) 0%, transparent 45%),
                    radial-gradient(circle at 85% 80%, rgba(27, 207, 180, 0.35) 0%, transparent 50%),
                    linear-gradient(135deg, #2b1b4d 0%, #6f35d8 48%, #1BCFB4 100%);
                overflow: hidden;
            }
            .auth-split-left::before {
                content: "";
                position: absolute;
                inset: 0;
                background-image:
                    linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
                background-size: 48px 48px;
                pointer-events: none;
            }
            .auth-split-right {
                flex: 0 0 40%;
                max-width: 40%;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2.5rem 2rem;
                background: #ffffff;
            }
            .auth-split-form-box {
                width: 100%;
                max-width: 400px;
            }
            .auth-feature-pill {
                background: rgba(255, 255, 255, 0.12);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.22);
                border-radius: 16px;
                padding: 1.1rem 1.25rem;
            }
            @media (max-width: 991.98px) {
                .auth-split-left {
                    display: none;
                }
                .auth-split-right {
                    flex: 0 0 100%;
                    max-width: 100%;
                    background: transparent;
                }
                .auth-split-form-box {
                    background: rgba(255, 255, 255, 0.92);
                    backdrop-filter: blur(16px);
                    padding: 1.5rem 1.25rem;
                    border-radius: 20px;
                    box-shadow: 0 20px 50px rgba(31, 41, 55, 0.08);
                }
            }
            @media (max-width: 575.98px) {
                .auth-split-right {
                    padding: 1.25rem 0.9rem;
                }
            }
        </style>
        @yield('style')
        
    </head>
    <body class="auth-premium-body">
        @yield('content')
        
        <script src="{{asset('assets/admin/vendor/libs/jquery/jquery.js')}}"></script>
        <script src="{{asset('assets/admin/vendor/libs/popper/popper.js')}}"></script>
        <script src="{{asset('assets/admin/vendor/js/bootstrap.js')}}"></script>
        <script src="{{asset('assets/admin/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
        <script src="{{asset('assets/admin/vendor/js/menu.js')}}"></script>
        <script src="{{asset('assets/admin/js/main.js')}}"></script>
        <script async defer src="https://buttons.github.io/buttons.js"></script>
        @yield('script')
        @include('admin.layouts.elements.sweet_alerts')
    </body>
</html>