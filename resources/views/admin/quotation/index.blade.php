@extends('admin.layouts.app')
@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Quotations</h4>
            <p class="text-muted mb-0 small">Create, manage, and export customer quotations</p>
        </div>
        <a href="{{ route('admin.quotations.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i class="bx bx-plus"></i> New Quotation
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.quotations.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold text-muted">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Quotation #, customer name, or phone">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach(['draft', 'sent', 'approved', 'rejected', 'expired'] as $st)
                            <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.quotations.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Quotation #</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quotations as $q)
                        @php
                            $badgeMap = [
                                'draft' => 'bg-label-secondary',
                                'sent' => 'bg-label-info',
                                'approved' => 'bg-label-success',
                                'rejected' => 'bg-label-danger',
                                'expired' => 'bg-label-warning',
                            ];
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('admin.quotations.show', $q->id) }}" class="fw-semibold text-primary">
                                    {{ $q->quotation_number }}
                                </a>
                            </td>
                            <td>{{ $q->quotation_date?->format('d M Y') }}</td>
                            <td>
                                <div class="fw-medium">{{ $q->customer_name }}</div>
                                @if($q->customer_phone)
                                    <small class="text-muted">{{ $q->customer_phone }}</small>
                                @endif
                            </td>
                            <td>{{ $q->items_count }}</td>
                            <td class="fw-semibold">₹{{ number_format((float) $q->total_amount, 2) }}</td>
                            <td>
                                <span class="badge {{ $badgeMap[$q->status] ?? 'bg-label-secondary' }}">
                                    {{ ucfirst($q->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.quotations.show', $q->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <a href="{{ route('admin.quotations.edit', $q->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bx bx-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.quotations.pdf', $q->id) }}" target="_blank" class="btn btn-sm btn-outline-info" title="PDF">
                                        <i class="bx bxs-file-pdf"></i>
                                    </a>
                                    <form action="{{ route('admin.quotations.duplicate', $q->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Duplicate">
                                            <i class="bx bx-copy"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.quotations.destroy', $q->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this quotation?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                No quotations found. <a href="{{ route('admin.quotations.create') }}">Create your first quotation</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($quotations->hasPages())
            <div class="card-footer">
                {{ $quotations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
