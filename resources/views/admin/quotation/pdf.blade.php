<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $quotation->quotation_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #A05AFF; padding-bottom: 12px; margin-bottom: 20px; }
        .title { font-size: 22px; font-weight: bold; color: #A05AFF; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        .text-right { text-align: right; }
        .totals { width: 260px; margin-left: auto; margin-top: 16px; }
        .totals td { border: none; padding: 4px 8px; }
        .totals tr.grand td { border-top: 2px solid #334155; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="title">{{ $company->company_name ?? config('app.name') }}</div>
            @if(!empty($company->address))<div>{{ $company->address }}</div>@endif
            @if(!empty($company->phone))<div>Phone: {{ $company->phone }}</div>@endif
        </div>
        <div class="text-right">
            <div><strong>QUOTATION</strong></div>
            <div># {{ $quotation->quotation_number }}</div>
            <div>Date: {{ $quotation->quotation_date?->format('d M Y') }}</div>
            @if($quotation->valid_until)<div>Valid Until: {{ $quotation->valid_until->format('d M Y') }}</div>@endif
        </div>
    </div>

    <div>
        <strong>Bill To:</strong><br>
        {{ $quotation->customer_name }}<br>
        @if($quotation->customer_phone){{ $quotation->customer_phone }}<br>@endif
        @if($quotation->customer_email){{ $quotation->customer_email }}<br>@endif
        @if($quotation->customer_address){{ $quotation->customer_address }}@endif
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Item</th>
                <th class="text-right">Qty</th>
                <th>Unit</th>
                <th class="text-right">Rate</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $item->item_name }}</strong>
                        @if($item->description)<br><small>{{ $item->description }}</small>@endif
                    </td>
                    <td class="text-right">{{ number_format((float) $item->quantity, 2) }}</td>
                    <td>{{ $item->unit }}</td>
                    <td class="text-right">{{ number_format((float) $item->rate, 2) }}</td>
                    <td class="text-right">{{ number_format((float) $item->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal</td>
            <td class="text-right">{{ number_format((float) $quotation->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td>Discount</td>
            <td class="text-right">- {{ number_format((float) $quotation->discount_amount, 2) }}</td>
        </tr>
        <tr>
            <td>Tax / GST</td>
            <td class="text-right">+ {{ number_format((float) $quotation->tax_amount, 2) }}</td>
        </tr>
        <tr class="grand">
            <td>Total</td>
            <td class="text-right">{{ number_format((float) $quotation->total_amount, 2) }}</td>
        </tr>
    </table>

    @if($quotation->notes)
        <div style="margin-top: 24px;">
            <strong>Notes:</strong><br>
            {{ $quotation->notes }}
        </div>
    @endif
</body>
</html>
