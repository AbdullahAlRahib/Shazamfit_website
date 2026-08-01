@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card bg-black text-white border-danger shadow-lg mt-4">
            <div class="card-header border-danger text-center py-4">
                <div class="mb-2">
                    <i class="bi bi-phone text-danger" style="font-size: 2rem;"></i>
                </div>
                <h3 class="fw-bold text-danger mb-0">LOGIN WITH <span class="text-white">PHONE</span></h3>
                <p class="text-secondary small mb-0">Enter your account's phone number</p>
            </div>

            <div class="card-body p-4">
                @error('phone')
                    <div class="alert alert-danger border-0 py-2 px-3 mb-3" style="background:rgba(220,53,69,.1);border-left:3px solid #dc3545!important;border-radius:4px;">
                        <i class="bi bi-exclamation-circle me-2"></i>{{ $message }}
                    </div>
                @enderror

                <form method="POST" action="{{ route('login.phone.send') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               class="form-control bg-dark text-white border-secondary"
                               placeholder="01XXXXXXXXX" required autofocus>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger fw-bold py-2 shadow">
                            <i class="bi bi-send me-2"></i>Send OTP
                        </button>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}" class="text-secondary text-decoration-none small">
                            <i class="bi bi-arrow-left me-1"></i>Login with Email instead
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
