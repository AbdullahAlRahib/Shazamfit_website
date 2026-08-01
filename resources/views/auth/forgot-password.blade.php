@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-5">
        <div class="card bg-black text-white border-danger shadow-lg">
            <div class="card-header border-danger text-center py-3">
                <h4 class="fw-bold text-danger mb-0">RECOVER <span class="text-white">ACCOUNT</span></h4>
            </div>
            
            <div class="card-body p-4">
                <p class="text-secondary small mb-4">
                    {{ __('Forgot your password? No problem. Enter your registered email address and we will send you a password reset link to your Gmail.') }}
                </p>

                @if (session('status'))
                    <div class="alert alert-success bg-success text-white border-0 mb-4">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label small fw-bold">REGISTERED EMAIL</label>
                        <input id="email" type="email" name="email" 
                               class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" required autofocus placeholder="example@gmail.com">
                        
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger fw-bold py-2">
                            SEND RESET LINK
                        </button>
                        <a href="{{ route('login') }}" class="btn btn-link text-secondary text-decoration-none small">
                            Back to Login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection