<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $quotation->quotation_number }}</title>
    <style>
        @page {
            margin: 10mm 10mm 14mm 10mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #1e293b;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .muted { color: #64748b; }

        /* Centered Company Logo Watermark on Every Page */
        .pdf-watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            width: 320px;
            height: 320px;
            margin-left: -160px;
            margin-top: -160px;
            opacity: 0.06;
            z-index: -1000;
            text-align: center;
        }
        .pdf-watermark img {
            max-width: 300px;
            max-height: 300px;
        }

        /* Fixed Footer */
        .fixed-footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
            height: 8mm;
            font-size: 8px;
            color: #64748b;
            border-top: 1px solid #cbd5e1;
            padding-top: 3px;
        }
        .fixed-footer table {
            width: 100%;
            border-collapse: collapse;
        }
        .fixed-footer td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        /* Executive Banner Header */
        .hero-banner {
            width: 100%;
            border-collapse: collapse;
            background-color: #1e1b4b;
            color: #ffffff;
            border-bottom: 3px solid #14b8a6;
            margin-bottom: 10px;
        }
        .hero-banner td {
            border: none;
            padding: 10px 14px;
            vertical-align: middle;
        }
        .hero-company {
            font-size: 16px;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 2px;
        }
        .hero-slogan {
            font-size: 8.5px;
            color: #5eead4;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .hero-contact {
            font-size: 8.5px;
            color: #cbd5e1;
            line-height: 1.38;
        }
        .hero-logo-box {
            display: inline-block;
            background: #ffffff;
            padding: 4px;
            border-radius: 5px;
            border: 1px solid #e2e8f0;
        }
        .hero-logo-box img {
            max-width: 64px;
            max-height: 50px;
            display: block;
        }
        .quote-pill {
            display: inline-block;
            background-color: #7c3aed;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 0.8px;
            padding: 3px 10px;
            border-radius: 4px;
            margin-top: 5px;
        }

        /* Client & Quote Cards */
        .cards-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 10px -8px;
        }
        .info-card {
            width: 50%;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 5px;
            padding: 7px 10px;
            vertical-align: top;
        }
        .info-card-label {
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #7c3aed;
            margin-bottom: 3px;
        }

        .intro-line {
            background-color: #f5f3ff;
            border-left: 3px solid #7c3aed;
            padding: 6px 10px;
            margin-bottom: 10px;
            font-size: 9px;
            color: #1e1b4b;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .items-table thead th {
            background-color: #1e1b4b;
            color: #ffffff;
            font-weight: bold;
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 6px 6px;
            border: 1px solid #1e1b4b;
            text-align: left;
        }
        .items-table tbody td {
            border: 1px solid #e2e8f0;
            padding: 6px 6px;
            vertical-align: top;
            font-size: 9px;
            background-color: rgba(255, 255, 255, 0.86);
        }
        .items-table tbody tr:nth-child(even) td {
            background-color: rgba(248, 250, 252, 0.9);
        }
        .items-table tbody tr {
            page-break-inside: avoid;
        }
        .item-title {
            font-weight: bold;
            font-size: 9.5px;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .dim-badge {
            display: inline-block;
            background-color: #ede9fe;
            color: #5b21b6;
            font-size: 8px;
            font-weight: bold;
            padding: 1.5px 5px;
            border-radius: 3px;
            margin-top: 2px;
        }
        .rounded-badge {
            display: inline-block;
            background-color: #ccfbf1;
            color: #0f766e;
            font-size: 8px;
            font-weight: bold;
            padding: 1.5px 5px;
            border-radius: 3px;
            margin-top: 2px;
            margin-left: 3px;
        }
        .item-thumb {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            margin: 1px 3px 1px 0;
        }

        /* Totals & Summary */
        .summary-grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: avoid;
        }
        .summary-grid > tbody > tr > td {
            border: none;
            vertical-align: top;
            padding: 0;
        }
        .notes-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 3px solid #14b8a6;
            border-radius: 4px;
            padding: 7px 10px;
            margin-right: 10px;
            font-size: 8.5px;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #cbd5e1;
        }
        .totals-table td {
            padding: 5px 8px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 9px;
            background-color: rgba(255, 255, 255, 0.92);
        }
        .totals-table tr.grand td {
            background-color: #1e1b4b;
            color: #ffffff;
            font-weight: bold;
            font-size: 10.5px;
            border-bottom: 3px solid #14b8a6;
        }

        /* Terms & Signatures */
        .terms-block {
            margin-top: 14px;
            page-break-inside: avoid;
        }
        .section-heading {
            font-size: 9.5px;
            font-weight: bold;
            color: #1e1b4b;
            border-bottom: 1.5px solid #e2e8f0;
            padding-bottom: 3px;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .terms-list {
            margin: 4px 0 10px 16px;
            padding: 0;
            font-size: 8.5px;
            color: #334155;
        }
        .terms-list li {
            margin-bottom: 3px;
        }
        .sig-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
            page-break-inside: avoid;
        }
        .sig-table td {
            border: none;
            width: 50%;
            vertical-align: bottom;
            padding: 0;
        }
        .sig-line {
            display: inline-block;
            width: 165px;
            border-top: 1px solid #475569;
            padding-top: 4px;
            font-weight: bold;
            font-size: 9px;
            color: #0f172a;
        }
    </style>
</head>
<body>
    @php
        $companyName = $company->company_name ?? config('app.name');
        $logoPath = (!empty($company->logo) && file_exists(public_path($company->logo)))
            ? public_path($company->logo)
            : public_path('assets/admin/img/dkaluminium-logo.jpg');
        $addressLine = collect([
            $company->address ?? null,
            $company->city ?? null,
            $company->state ?? null,
            $company->zip_code ?? null,
            $company->country ?? null,
        ])->filter()->implode(', ');
        $totalAreaSqFt = $quotation->items->sum(fn ($i) => (float) $i->quantity);
    @endphp

    <!-- Watermark on Every Page -->
    @if(file_exists($logoPath))
        <div class="pdf-watermark">
            <img src="{{ $logoPath }}" alt="">
        </div>
    @endif

    <!-- Fixed Footer on Every Page -->
    <div class="fixed-footer">
        <table>
            <tr>
                <td style="width: 38%;">
                    @if(file_exists($logoPath))
                        <img src="{{ $logoPath }}" alt="Logo" style="height: 14px; vertical-align: middle; margin-right: 4px;">
                    @endif
                    <span class="fw-bold" style="color: #0f172a;">{{ $companyName }}</span>
                </td>
                <td class="text-center" style="width: 32%;">
                    Quote # {{ $quotation->quotation_number }}
                </td>
                <td class="text-right" style="width: 30%;">
                    {{ $quotation->quotation_date?->format('d M Y') }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Header Banner -->
    <table class="hero-banner">
        <tr>
            <td style="width: 68%;">
                <div class="hero-company">{{ $companyName }}</div>
                @if(!empty($company->slogan))
                    <div class="hero-slogan">{{ $company->slogan }}</div>
                @endif
                <div class="hero-contact">
                    @if($addressLine)<div>{{ $addressLine }}</div>@endif
                    @if(!empty($company->phone))<span>Phone: {{ $company->phone }}</span>@endif
                    @if(!empty($company->email))<span style="margin-left: 10px;">Email: {{ $company->email }}</span>@endif
                    @if(!empty($company->gst_number))<div>GSTIN: {{ $company->gst_number }}</div>@endif
                </div>
            </td>
            <td class="text-right" style="width: 32%;">
                @if(file_exists($logoPath))
                    <span class="hero-logo-box">
                        <img src="{{ $logoPath }}" alt="{{ $companyName }}">
                    </span><br>
                @endif
                <span class="quote-pill">QUOTATION</span>
            </td>
        </tr>
    </table>

    <!-- Client & Quote Info Cards -->
    <table class="cards-table">
        <tr>
            <td class="info-card">
                <div class="info-card-label">Bill To / Client</div>
                <div class="fw-bold" style="font-size: 10.5px; color: #0f172a;">{{ $quotation->customer_name }}</div>
                @if($quotation->customer_phone)<div>Phone: {{ $quotation->customer_phone }}</div>@endif
                @if($quotation->customer_email)<div>Email: {{ $quotation->customer_email }}</div>@endif
                @if($quotation->customer_address)<div class="muted" style="margin-top: 2px;">{{ $quotation->customer_address }}</div>@endif
            </td>
            <td class="info-card">
                <div class="info-card-label">Quotation Details</div>
                <div><strong>Quote No.:</strong> {{ $quotation->quotation_number }}</div>
                <div><strong>Quote Date:</strong> {{ $quotation->quotation_date?->format('d M Y') }}</div>
                @if($quotation->valid_until)<div><strong>Valid Until:</strong> {{ $quotation->valid_until->format('d M Y') }}</div>@endif
                <div><strong>Total Items:</strong> {{ $quotation->items->count() }} Nos ({{ number_format($totalAreaSqFt, 2) }} Sq.Ft)</div>
            </td>
        </tr>
    </table>

    <div class="intro-line">
        <strong>Subject:</strong> Quotation for supply and installation of architectural Aluminium &amp; uPVC Windows &amp; Doors for your project.
    </div>

    <!-- Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">#</th>
                <th style="width: 23%;">Product Preview</th>
                <th style="width: 40%;">Item &amp; Dimensions</th>
                <th style="width: 10%;" class="text-right">Area / Qty</th>
                <th style="width: 10%;" class="text-right">Rate (INR)</th>
                <th style="width: 12%;" class="text-right">Amount (INR)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $idx => $item)
                <tr>
                    <td class="text-center fw-bold">{{ $idx + 1 }}</td>
                    <td>
                        @if($item->images->isNotEmpty())
                            @foreach($item->images as $img)
                                @if(file_exists(public_path($img->image_path)))
                                    <img src="{{ public_path($img->image_path) }}" class="item-thumb" alt="Product Image">
                                @endif
                            @endforeach
                        @else
                            <span class="muted" style="font-size: 8px;">No image</span>
                        @endif
                    </td>
                    <td>
                        <div class="item-title">{{ $item->design_name ?? $item->item_name }}</div>
                        @if($item->width || $item->height)
                            <div>
                                <span class="dim-badge">
                                    {{ rtrim(rtrim(number_format((float) ($item->width ?? 0), 2), '0'), '.') }} mm × {{ rtrim(rtrim(number_format((float) ($item->height ?? 0), 2), '0'), '.') }} mm
                                </span>
                            </div>
                        @endif
                        @php
                            $specMap = [
                                'Series' => $item->series,
                                'Location' => $item->location,
                                'Glazing' => $item->glazing,
                                'Profile Color' => $item->profile_color,
                                'Mesh Type' => $item->mesh_type,
                                'Track' => $item->track,
                                'Track RI' => $item->track_ri,
                                'Sliding Sash' => $item->sliding_sash,
                                'Sliding Sash RI' => $item->sliding_sash_ri,
                                'Flyscreen Sash' => $item->flyscreen_sash,
                                'AI Rail' => $item->ai_rail,
                                'Accessories Type' => $item->accessories_type,
                                'Handle Type' => $item->handle_type,
                                'Handle Color' => $item->handle_color,
                                'Roller' => $item->roller,
                                'Outer' => $item->outer,
                                'Outer AI' => $item->outer_ai,
                            ];
                            $filledSpecs = array_filter($specMap, fn ($v) => !is_null($v) && $v !== '');
                        @endphp
                        @if(!empty($filledSpecs))
                            <div style="font-size: 8px; color: #334155; margin-top: 3px; line-height: 1.4;">
                                @foreach($filledSpecs as $lbl => $val)
                                    <span style="margin-right: 6px;"><strong>{{ $lbl }}:</strong> {{ $val }}</span>
                                @endforeach
                            </div>
                        @endif
                        @if($item->description)
                            <div class="muted" style="margin-top: 2px;">{{ $item->description }}</div>
                        @endif
                    </td>
                    <td class="text-right">
                        <strong>{{ number_format((float) $item->quantity, 2) }}</strong><br>
                        <span class="muted" style="font-size: 8px;">{{ $item->unit }}</span>
                    </td>
                    <td class="text-right">{{ number_format((float) $item->rate, 2) }}</td>
                    <td class="text-right fw-bold" style="color: #0f172a;">{{ number_format((float) $item->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary & Totals -->
    <table class="summary-grid">
        <tr>
            <td style="width: 54%;">
                <div class="notes-box">
                    <div class="fw-bold" style="color: #1e1b4b; margin-bottom: 3px;">Summary Overview</div>
                    <div><strong>Total Items:</strong> {{ $quotation->items->count() }} Nos &nbsp;|&nbsp; <strong>Total Area:</strong> {{ number_format($totalAreaSqFt, 2) }} Sq.Ft</div>
                    @if($quotation->notes)
                        <div style="margin-top: 4px; padding-top: 4px; border-top: 1px solid #e2e8f0;">
                            <strong>Notes:</strong> {{ $quotation->notes }}
                        </div>
                    @endif
                </div>
            </td>
            <td style="width: 46%;">
                <table class="totals-table">
                    <tr>
                        <td class="muted fw-bold">Subtotal</td>
                        <td class="text-right fw-bold">₹ {{ number_format((float) $quotation->subtotal, 2) }}</td>
                    </tr>
                    @if((float) $quotation->discount_amount > 0)
                        <tr>
                            <td class="muted fw-bold">Discount</td>
                            <td class="text-right" style="color: #0f766e; font-weight: bold;">- ₹ {{ number_format((float) $quotation->discount_amount, 2) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="muted fw-bold">Tax / GST</td>
                        <td class="text-right">+ ₹ {{ number_format((float) $quotation->tax_amount, 2) }}</td>
                    </tr>
                    <tr class="grand">
                        <td>Grand Total</td>
                        <td class="text-right">₹ {{ number_format((float) $quotation->total_amount, 2) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Terms & Signatures (flows naturally without forced blank pages) -->
    <div class="terms-block">
        <div class="section-heading">Terms &amp; Conditions</div>

        @if(!empty($company->terms_conditions))
            <div style="white-space: pre-line; font-size: 8.5px; color: #334155;">{{ $company->terms_conditions }}</div>
        @else
            <ol class="terms-list">
                <li><strong>Payment Terms:</strong> 50% advance along with the confirmed order and 50% prior to dispatch/delivery.</li>
                <li><strong>Validity:</strong> This quotation is valid for 30 days from the quotation date.</li>
                <li><strong>Measurement Basis:</strong> Area calculations use 6-inch round-up on each converted dimension (Width &amp; Height in mm ÷ 25.4).</li>
                <li><strong>Site Readiness:</strong> Plastering, flooring, sill levelling, and first coat of paint should be completed before installation.</li>
                <li><strong>Unloading &amp; Storage:</strong> Safe unloading and on-site storage of materials shall be arranged by the client.</li>
            </ol>
        @endif

        <table class="sig-table">
            <tr>
                <td>
                    @if(!empty($company->signature) && file_exists(public_path($company->signature)))
                        <img src="{{ public_path($company->signature) }}" alt="Signature" style="max-height: 40px; margin-bottom: 3px;"><br>
                    @endif
                    <div class="sig-line">For {{ $companyName }}<br><span class="muted" style="font-weight: normal;">Authorized Signatory</span></div>
                </td>
                <td class="text-right">
                    <div class="sig-line text-center">Customer Signature<br><span class="muted" style="font-weight: normal;">{{ $quotation->customer_name }}</span></div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
