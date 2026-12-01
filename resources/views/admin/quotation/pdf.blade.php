<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $quotation->quotation_number }}</title>
    <style>
        @page {
            margin: 18mm 12mm 22mm 12mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #111827;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }
        .page-break {
            page-break-after: always;
        }
        .fixed-footer {
            position: fixed;
            bottom: -14mm;
            left: 0;
            right: 0;
            height: 12mm;
            font-size: 9px;
            color: #111827;
            border-top: 1px solid #e5e7eb;
            padding-top: 4px;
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
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }

        /* Cover Page */
        .cover-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .cover-header td {
            border: none;
            vertical-align: top;
            padding: 0;
        }
        .company-title {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .cover-logo {
            max-width: 110px;
            max-height: 75px;
        }
        .section-heading {
            font-size: 11px;
            font-weight: bold;
            margin-top: 14px;
            margin-bottom: 6px;
        }

        /* Quote Meta Bar (Gray Header Style) */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .meta-table th {
            background-color: #7c7c7c;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 5px 8px;
            border: 1px solid #9ca3af;
            font-size: 10px;
        }
        .meta-table td {
            padding: 6px 8px;
            border: 1px solid #9ca3af;
            vertical-align: top;
            font-size: 10px;
        }

        /* Sales Line Table */
        .sales-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sales-table thead th {
            background-color: #7c7c7c;
            color: #ffffff;
            font-weight: bold;
            padding: 6px 6px;
            border: 1px solid #9ca3af;
            font-size: 10px;
        }
        .sales-table tbody td {
            border: 1px solid #9ca3af;
            padding: 7px 6px;
            vertical-align: top;
            font-size: 9.5px;
        }
        .sales-table tr {
            page-break-inside: avoid;
        }

        .item-visual-header {
            text-align: center;
            margin-bottom: 8px;
            font-size: 9.5px;
        }
        .item-images-box {
            text-align: center;
            margin: 8px 0;
        }
        .item-images-box img {
            max-width: 135px;
            max-height: 115px;
            border: 1px solid #cbd5e1;
            margin: 2px;
            object-fit: contain;
        }
        .item-visual-footer {
            text-align: center;
            margin-top: 8px;
            font-size: 9px;
            color: #374151;
        }

        .spec-table {
            width: 100%;
            border-collapse: collapse;
        }
        .spec-table td {
            border: none !important;
            padding: 1.5px 3px !important;
            font-size: 9.5px !important;
            vertical-align: top;
        }
        .spec-label {
            width: 44%;
            color: #111827;
        }
        .spec-val {
            width: 56%;
            color: #111827;
        }

        /* Totals Block */
        .summary-wrap {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: avoid;
        }
        .summary-wrap > tbody > tr > td {
            border: none;
            vertical-align: top;
            padding: 0;
        }
        .totals-box {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-box td {
            border: 1px solid #9ca3af;
            padding: 5px 8px;
            font-size: 10px;
        }
        .totals-box tr.grand td {
            font-weight: bold;
            font-size: 10.5px;
            background-color: #f8fafc;
        }

        /* Terms & Signatures */
        .terms-title {
            font-size: 11px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 8px;
        }
        .terms-list {
            margin: 0 0 14px 16px;
            padding: 0;
            font-size: 9.5px;
        }
        .terms-list li {
            margin-bottom: 4px;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 40px;
        }
        .signature-table td {
            border: none;
            font-size: 10px;
            font-weight: bold;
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
    @endphp

    <!-- Fixed Footer on Every Page -->
    <div class="fixed-footer">
        <table>
            <tr>
                <td style="width: 30%;">
                    @if(file_exists($logoPath))
                        <img src="{{ $logoPath }}" alt="Logo" style="height: 22px; vertical-align: middle;">
                    @endif
                    <span class="fw-bold" style="margin-left: 4px;">{{ $companyName }}</span>
                </td>
                <td class="text-center" style="width: 40%;">
                    Quote # {{ $quotation->quotation_number }}
                </td>
                <td class="text-right fw-bold" style="width: 30%;">
                    {{ $quotation->quotation_date?->format('d-m-Y') }}
                </td>
            </tr>
        </table>
    </div>

    <!-- PAGE 1: COVER LETTER -->
    <table class="cover-header">
        <tr>
            <td style="width: 68%;">
                <div class="company-title">{{ $companyName }}</div>
                @if($addressLine)<div>{{ $addressLine }}</div>@endif
                @if(!empty($company->phone))<div>Contact No. : {{ $company->phone }}</div>@endif
                @if(!empty($company->email))<div>Email : {{ $company->email }}</div>@endif
                @if(!empty($company->gst_number))<div>GSTIN : {{ $company->gst_number }}</div>@endif
            </td>
            <td class="text-right" style="width: 32%;">
                @if(file_exists($logoPath))
                    <img src="{{ $logoPath }}" alt="{{ $companyName }}" class="cover-logo">
                @endif
            </td>
        </tr>
    </table>

    <p class="fw-bold">Subject: Quotation for supply and installation of Aluminium &amp; uPVC Windows &amp; Doors for your ongoing Project.</p>

    <p>Dear {{ $quotation->customer_name }},</p>
    <p>
        In continuation of our ongoing discussions and the requirements provided by you, we are pleased to offer for the supply and installation of architectural windows and doors for your ongoing project.
    </p>
    <p>Our detailed costing is enclosed.</p>

    <div class="section-heading">About {{ $companyName }} :</div>
    <p>
        We are committed to delivering precision-engineered aluminium and uPVC window and door systems designed for durability, acoustic insulation, thermal comfort, and modern architectural aesthetics.
    </p>
    <p>
        Every profile, hardware component, and glazing specification is carefully selected and fabricated to enhance your building facade while providing long-lasting protection from noise, heat, rain, and dust.
    </p>

    <div class="section-heading">Proposal Scope :</div>
    <p>Our offer comprises the following enclosed for your kind perusal:</p>
    <p style="margin-left: 12px;">
        a. Window &amp; Door design, specification, and value<br>
        b. Terms and Conditions
    </p>
    <p>We now look forward to being of service to you.</p>

    <p style="margin-top: 24px;" class="fw-bold">For {{ $companyName }},</p>
    <p style="margin-top: 32px;">Authorized Signatory</p>

    <div class="page-break"></div>

    <!-- PAGE 2+: QUOTATION DETAILS & SALES LINE TABLE -->
    <table class="meta-table">
        <thead>
            <tr>
                <th style="width: 50%;">To</th>
                <th style="width: 50%;">Deliver To</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>{{ $quotation->customer_name }}</strong><br>
                    @if($quotation->customer_phone)Phone: {{ $quotation->customer_phone }}<br>@endif
                    @if($quotation->customer_email)Email: {{ $quotation->customer_email }}@endif
                </td>
                <td>
                    <strong>{{ $quotation->customer_name }}</strong><br>
                    @if($quotation->customer_address){{ $quotation->customer_address }}@endif
                </td>
            </tr>
        </tbody>
    </table>

    <table class="meta-table">
        <thead>
            <tr>
                <th style="width: 28%;">Quote No.</th>
                <th style="width: 24%;">Quote Date</th>
                <th style="width: 48%;">Responsible</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $quotation->quotation_number }}</td>
                <td>{{ $quotation->quotation_date?->format('d-m-Y') }}</td>
                <td>{{ $companyName }}</td>
            </tr>
        </tbody>
    </table>

    <table class="sales-table">
        <thead>
            <tr>
                <th style="width: 33%;" class="text-center">Sales Line</th>
                <th style="width: 43%;" class="text-center">Details</th>
                <th style="width: 6%;" class="text-center">Qty</th>
                <th style="width: 9%;" class="text-right">Rate<br>(INR)</th>
                <th style="width: 9%;" class="text-right">Amount<br>(INR)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $idx => $item)
                @php
                    $specs = [
                        'Series' => $item->series,
                        'Location' => $item->location,
                        'Design Name' => $item->design_name ?? $item->item_name,
                        'Size (width x height)' => ($item->width || $item->height) ? trim(($item->width ?? '') . ' x ' . ($item->height ?? ''), ' x') : null,
                        'Glazing' => $item->glazing,
                        'Profile Color' => $item->profile_color,
                        'MeshType' => $item->mesh_type,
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
                @endphp
                <tr>
                    <!-- Sales Line (Visual + Size + Images) -->
                    <td>
                        <div class="item-visual-header">
                            <strong>{{ $idx + 1 }}. - {{ $idx + 1 }}</strong><br>
                            @if($item->width || $item->height)
                                Size : W = {{ $item->width ?? '-' }}; H = {{ $item->height ?? '-' }}<br>
                            @endif
                            {{ $item->design_name ?? $item->item_name }}
                        </div>

                        @if($item->images->isNotEmpty())
                            <div class="item-images-box">
                                @foreach($item->images as $img)
                                    @if(file_exists(public_path($img->image_path)))
                                        <img src="{{ public_path($img->image_path) }}" alt="Product Image">
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        <div class="item-visual-footer">
                            View From Inside<br>
                            Unit : {{ $item->unit }}
                        </div>
                    </td>

                    <!-- Details (19 Spec Fields) -->
                    <td>
                        <table class="spec-table">
                            @foreach($specs as $label => $value)
                                @if(!is_null($value) && $value !== '')
                                    <tr>
                                        <td class="spec-label">{{ $label }} :</td>
                                        <td class="spec-val">{{ $value }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </table>
                    </td>

                    <td class="text-center">{{ rtrim(rtrim(number_format((float) $item->quantity, 2), '0'), '.') }}</td>
                    <td class="text-right">{{ number_format((float) $item->rate, 2) }}</td>
                    <td class="text-right">{{ number_format((float) $item->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary Totals -->
    <table class="summary-wrap">
        <tr>
            <td style="width: 48%; padding-right: 12px;">
                <div class="fw-bold" style="margin-bottom: 4px;">Total Items : {{ $quotation->items->count() }} Nos</div>
                @if($quotation->valid_until)
                    <div>Valid Until : {{ $quotation->valid_until->format('d-m-Y') }}</div>
                @endif
            </td>
            <td style="width: 52%;">
                <table class="totals-box">
                    <tr>
                        <td class="fw-bold" style="width: 52%;">Sub Total</td>
                        <td class="text-right fw-bold" style="width: 36%;">{{ number_format((float) $quotation->subtotal, 2) }}</td>
                        <td style="width: 12%;">Rs.</td>
                    </tr>
                    @if((float) $quotation->discount_amount > 0)
                        <tr>
                            <td class="fw-bold">Discount</td>
                            <td class="text-right">- {{ number_format((float) $quotation->discount_amount, 2) }}</td>
                            <td>Rs.</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="fw-bold">Tax / GST</td>
                        <td class="text-right">{{ number_format((float) $quotation->tax_amount, 2) }}</td>
                        <td>Rs.</td>
                    </tr>
                    <tr class="grand">
                        <td>Grand Total</td>
                        <td class="text-right">{{ number_format((float) $quotation->total_amount, 2) }}</td>
                        <td>Rs.</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="page-break"></div>

    <!-- TERMS & CONDITIONS PAGE -->
    <div class="terms-title">Terms and Conditions:-</div>
    @if(!empty($quotation->notes))
        <p style="margin-bottom: 10px;"><strong>Project Notes:</strong> {{ $quotation->notes }}</p>
    @endif

    @if(!empty($company->terms_conditions))
        <div style="white-space: pre-line; font-size: 9.5px;">{{ $company->terms_conditions }}</div>
    @else
        <ol class="terms-list">
            <li><strong>Payment terms:</strong> 50% advance along with the order, 50% before delivery.</li>
            <li>Validation of quote is 30 days from the quotation date.</li>
            <li>The prices are based on the sizes provided by the customer. Any site variation beyond +/- 30mm will be charged on a pro-rata basis.</li>
            <li>Material unloading &amp; safe site storage will be in the client's scope.</li>
            <li>Installation should happen after plastering, flooring, and first coat of paint are completed.</li>
            <li>All disputes shall be subject to local jurisdiction only.</li>
        </ol>
    @endif

    <p style="margin-top: 16px;">
        I hereby accept the estimate as per above mentioned price and specifications. I have read and understood the terms &amp; conditions and agree to them.
    </p>

    <table class="signature-table">
        <tr>
            <td style="width: 50%;">Authorized Signatory</td>
            <td class="text-right" style="width: 50%;">Signature of Customer.</td>
        </tr>
    </table>
</body>
</html>
