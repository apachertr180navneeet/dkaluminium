@extends('admin.layouts.app')
@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Edit Quotation — {{ $quotation->quotation_number }}</h4>
        <a href="{{ route('admin.quotations.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.quotations.update', $quotation->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.quotation._form')
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.quotations.show', $quotation->id) }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Quotation</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
