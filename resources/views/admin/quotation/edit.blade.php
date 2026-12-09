@extends('admin.layouts.app')
@section('content')
<div class="container-fluid flex-grow-1 py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <div>
            <h4 class="fw-bold mb-0">Edit Quotation — {{ $quotation->quotation_number }}</h4>
        </div>
        <a href="{{ route('admin.quotations.show', $quotation->id) }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1" style="border-radius: 12px;">
            <i class="bx bx-arrow-back"></i> Back to Quotation
        </a>
    </div>

    <form action="{{ route('admin.quotations.update', $quotation->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.quotation._form')
    </form>
</div>
@endsection
