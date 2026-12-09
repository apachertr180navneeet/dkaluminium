@extends('admin.layouts.app')
@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Quotation {{ $quotation->quotation_number }}</h4>
            <p class="text-muted mb-0 small">Dated {{ $quotation->quotation_date?->format('d M Y') }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.quotations.pdf', $quotation->id) }}" target="_blank" class="btn btn-info">
                <i class="bx bxs-file-pdf"></i> Download PDF
            </a>
            <a href="{{ route('admin.quotations.edit', $quotation->id) }}" class="btn btn-primary">
                <i class="bx bx-edit"></i> Edit
            </a>
            <a href="{{ route('admin.quotations.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <h6 class="text-muted text-uppercase small fw-bold">Bill To</h6>
                            <div class="fw-bold fs-5">{{ $quotation->customer_name }}</div>
                            @if($quotation->customer_phone)<div>{{ $quotation->customer_phone }}</div>@endif
                            @if($quotation->customer_email)<div>{{ $quotation->customer_email }}</div>@endif
                            @if($quotation->customer_address)<div class="text-muted small mt-1">{{ $quotation->customer_address }}</div>@endif
                        </div>
                        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                            <h6 class="text-muted text-uppercase small fw-bold">Details</h6>
                            <div><strong>Number:</strong> {{ $quotation->quotation_number }}</div>
                            <div><strong>Date:</strong> {{ $quotation->quotation_date?->format('d M Y') }}</div>
                            @if($quotation->valid_until)
                                <div><strong>Valid Until:</strong> {{ $quotation->valid_until->format('d M Y') }}</div>
                            @endif
                        </div>
                    </div>

                    @foreach($quotation->items as $i => $item)
                        <div class="border rounded-3 p-3 mb-3 bg-light">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div>
                                    <span class="badge bg-label-primary me-2">#{{ $i + 1 }}</span>
                                    <strong class="fs-6">{{ $item->design_name ?? $item->item_name }}</strong>
                                    @if($item->width || $item->height)
                                        <span class="badge bg-label-info ms-2">
                                            {{ rtrim(rtrim(number_format((float) ($item->width ?? 0), 2), '0'), '.') }} mm × {{ rtrim(rtrim(number_format((float) ($item->height ?? 0), 2), '0'), '.') }} mm
                                        </span>
                                    @endif
                                    @if($item->description)<div class="text-muted small mt-1">{{ $item->description }}</div>@endif
                                </div>
                                <div class="fw-bold text-primary">
                                    {{ number_format((float) $item->quantity, 2) }} {{ $item->unit }} × ₹{{ number_format((float) $item->rate, 2) }} = ₹{{ number_format((float) $item->amount, 2) }}
                                </div>
                            </div>
                            <div class="row g-2 small mb-2">
                                @if($item->series)<div class="col-6 col-md-4"><span class="text-muted">Series:</span> <strong>{{ $item->series }}</strong></div>@endif
                                @if($item->location)<div class="col-6 col-md-4"><span class="text-muted">Location:</span> <strong>{{ $item->location }}</strong></div>@endif
                                @if($item->glazing)<div class="col-6 col-md-4"><span class="text-muted">Glazing:</span> <strong>{{ $item->glazing }}</strong></div>@endif
                                @if($item->profile_color)<div class="col-6 col-md-4"><span class="text-muted">Profile Color:</span> <strong>{{ $item->profile_color }}</strong></div>@endif
                                @if($item->mesh_type)<div class="col-6 col-md-4"><span class="text-muted">Mesh Type:</span> <strong>{{ $item->mesh_type }}</strong></div>@endif
                                @if($item->track)<div class="col-6 col-md-4"><span class="text-muted">Track:</span> <strong>{{ $item->track }}</strong></div>@endif
                                @if($item->track_ri)<div class="col-6 col-md-4"><span class="text-muted">Track RI:</span> <strong>{{ $item->track_ri }}</strong></div>@endif
                                @if($item->sliding_sash)<div class="col-6 col-md-4"><span class="text-muted">Sliding Sash:</span> <strong>{{ $item->sliding_sash }}</strong></div>@endif
                                @if($item->sliding_sash_ri)<div class="col-6 col-md-4"><span class="text-muted">Sliding Sash RI:</span> <strong>{{ $item->sliding_sash_ri }}</strong></div>@endif
                                @if($item->flyscreen_sash)<div class="col-6 col-md-4"><span class="text-muted">Flyscreen Sash:</span> <strong>{{ $item->flyscreen_sash }}</strong></div>@endif
                                @if($item->ai_rail)<div class="col-6 col-md-4"><span class="text-muted">AI Rail:</span> <strong>{{ $item->ai_rail }}</strong></div>@endif
                                @if($item->accessories_type)<div class="col-6 col-md-4"><span class="text-muted">Accessories Type:</span> <strong>{{ $item->accessories_type }}</strong></div>@endif
                                @if($item->handle_type)<div class="col-6 col-md-4"><span class="text-muted">Handle Type:</span> <strong>{{ $item->handle_type }}</strong></div>@endif
                                @if($item->handle_color)<div class="col-6 col-md-4"><span class="text-muted">Handle Color:</span> <strong>{{ $item->handle_color }}</strong></div>@endif
                                @if($item->roller)<div class="col-6 col-md-4"><span class="text-muted">Roller:</span> <strong>{{ $item->roller }}</strong></div>@endif
                                @if($item->outer)<div class="col-6 col-md-4"><span class="text-muted">Outer:</span> <strong>{{ $item->outer }}</strong></div>@endif
                                @if($item->outer_ai)<div class="col-6 col-md-4"><span class="text-muted">Outer AI:</span> <strong>{{ $item->outer_ai }}</strong></div>@endif
                            </div>
                            @if($item->images->isNotEmpty())
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach($item->images as $img)
                                        <a href="{{ asset($img->image_path) }}" target="_blank" class="d-inline-block rounded border overflow-hidden bg-white" style="width: 72px; height: 72px;">
                                            <img src="{{ asset($img->image_path) }}" alt="Product Image" style="width: 100%; height: 100%; object-fit: cover;">
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <div class="row mt-4">
                        <div class="col-md-6">
                            @if($quotation->notes)
                                <h6 class="text-muted text-uppercase small fw-bold">Notes</h6>
                                <p class="text-muted small mb-0">{{ $quotation->notes }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="text-muted">Subtotal</td>
                                    <td class="text-end fw-semibold">₹{{ number_format((float) $quotation->subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Discount</td>
                                    <td class="text-end">- ₹{{ number_format((float) $quotation->discount_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tax / GST</td>
                                    <td class="text-end">+ ₹{{ number_format((float) $quotation->tax_amount, 2) }}</td>
                                </tr>
                                <tr class="border-top fs-5">
                                    <th>Total</th>
                                    <th class="text-end text-primary">₹{{ number_format((float) $quotation->total_amount, 2) }}</th>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Update Status</div>
                <div class="card-body">
                    <form action="{{ route('admin.quotations.status', $quotation->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <select name="status" class="form-select">
                                @foreach(['draft', 'sent', 'approved', 'rejected', 'expired'] as $st)
                                    <option value="{{ $st }}" @selected($quotation->status === $st)>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Save Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
