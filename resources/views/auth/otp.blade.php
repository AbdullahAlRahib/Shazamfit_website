@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card bg-black text-white border-danger shadow-lg mt-4">
            <div class="card-header border-danger text-center py-4">
                <div class="mb-2">
                    <i class="bi bi-shield-lock text-danger" style="font-size: 2rem;"></i>
                </div>
                <h3 class="fw-bold text-danger mb-0">VERIFY <span class="text-white">EMAIL</span></h3>
                <p class="text-secondary small mb-0">Enter the 6-digit code sent to your email</p>
            </div>

            <div class="card-body p-4">
                @if(session('info'))
                    <div class="alert alert-info border-0 py-2 px-3 mb-3" style="background:rgba(13,202,240,.1);color:#6edff6;border-left:3px solid #0dcaf0!important;border-radius:4px;">
                        <i class="bi bi-envelope me-2"></i>{{ session('info') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('otp.verify') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-danger">OTP CODE</label>
                        <input
                            type="text"
                            name="otp"
                            maxlength="6"
                            class="form-control bg-dark text-white border-secondary text-center @error('otp') is-invalid @enderror"
                            style="font-size: 1.8rem; letter-spacing: 12px; font-weight: 700;"
                            placeholder="••••••"
                            autocomplete="one-time-code"
                            inputmode="numeric"
                            autofocus
                        >
                        @error('otp')
                            <span class="invalid-feedback text-center d-block"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger fw-bold py-2 shadow">
                            <i class="bi bi-check-circle me-2"></i>VERIFY & CONTINUE
                        </button>
                    </div>
                </form>

                <hr class="border-secondary my-3">

                <form method="POST" action="{{ route('otp.resend') }}">
                    @csrf
                    <div class="text-center">
                        <p class="text-secondary small mb-2">Didn't receive the code?</p>
                        <button type="submit" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-clockwise me-1"></i>Resend OTP
                        </button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <p class="text-secondary small mb-0">
                        Wrong email? <a href="{{ route('register') }}" class="text-danger text-decoration-none fw-bold">Register again</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-submit when 6 digits entered
document.querySelector('input[name="otp"]').addEventListener('input', function () {
    if (this.value.length === 6) {
        this.closest('form').submit();
    }
});
</script>
@endsection
