@extends('layouts.admin')
@section('title', 'Add Promo Code')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">Add Promo Code</h5>
    <a href="{{ route('admin.promo-codes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card-dark p-4" style="max-width:640px">
    <form method="POST" action="{{ route('admin.promo-codes.store') }}">
        @csrf
        @include('admin.promo-codes._form')

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-2"></i>Save Promo Code
            </button>
            <a href="{{ route('admin.promo-codes.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
