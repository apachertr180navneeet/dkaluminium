@extends('admin.layouts.app')
@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Create Quotation</h4>
            <p class="text-muted mb-0 small">Prepare a new quotation with line items, taxes, and customer details</p>
        </div>
        <a href="{{ route('admin.quotations.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1" style="border-radius: 12px;">
            <i class="bx bx-arrow-back"></i> Back to Quotations
        </a>
    </div>

    <form action="{{ route('admin.quotations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.quotation._form')
    </form>
</div>
@endsection
