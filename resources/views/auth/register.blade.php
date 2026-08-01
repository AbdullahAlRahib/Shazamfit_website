@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-6 col-lg-5">
        <div class="card bg-black text-white border-danger shadow-lg mt-4">
            <div class="card-header border-danger text-center py-4">
                <h3 class="fw-bold text-danger mb-0">CREATE <span class="text-white">ACCOUNT</span></h3>
                <p class="text-secondary small mb-0">Join Shazam Fit for Authentic USA Supplements</p>
            </div>
            
            <div class="card-body p-4">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-danger">FULL NAME</label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus placeholder="Enter your name">
                        @error('name')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-danger">EMAIL ADDRESS</label>
                        <input type="email" name="email" class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="example@gmail.com">
                        @error('email')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-danger">PHONE NUMBER <span class="text-secondary fw-normal">(optional — add it if you want to log in with Phone later)</span></label>
                        <input type="text" name="phone" class="form-control bg-dark text-white border-secondary @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="01712345678">
                        @error('phone')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-danger">PASSWORD</label>
                            <input type="password" id="reg_password" name="password" class="form-control bg-dark text-white border-secondary @error('password') is-invalid @enderror" required>
                            @error('password')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-danger">CONFIRM</label>
                            <input type="password" id="reg_password_confirmation" name="password_confirmation" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="showPass" onclick="toggleRegPassword()">
                        <label class="form-check-label text-secondary small" for="showPass">Show Passwords</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger fw-bold py-2 shadow">
                            SIGN UP NOW
                        </button>
                        <p class="text-center small mt-3">
                            <span class="text-secondary">Already have an account?</span> 
                            <a href="{{ route('login') }}" class="text-danger text-decoration-none fw-bold">Login</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleRegPassword() {
    let p = document.getElementById("reg_password");
    let c = document.getElementById("reg_password_confirmation");
    if (p.type === "password") {
        p.type = "text";
        c.type = "text";
    } else {
        p.type = "password";
        c.type = "password";
    }
}
</script>
@endsection