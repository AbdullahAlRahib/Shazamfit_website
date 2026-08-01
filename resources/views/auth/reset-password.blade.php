@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-5">
        <div class="card bg-black text-white border-danger shadow-lg">
            <div class="card-header border-danger text-center py-3">
                <h4 class="fw-bold text-danger mb-0">RESET <span class="text-white">PASSWORD</span></h4>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('password.store') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">EMAIL ADDRESS</label>
                        <input type="email" name="email" class="form-control bg-dark text-white border-secondary" value="{{ old('email', $request->email) }}" required readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">NEW PASSWORD</label>
                        <input type="password" id="reset_password" name="password" class="form-control bg-dark text-white border-secondary @error('password') is-invalid @enderror" required autofocus>
                        @error('password')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">CONFIRM NEW PASSWORD</label>
                        <input type="password" id="reset_password_confirmation" name="password_confirmation" class="form-control bg-dark text-white border-secondary" required>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="toggleCheck" onclick="toggleResetFields()">
                        <label class="form-check-label text-secondary small" for="toggleCheck">
                            Show Passwords
                        </label>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 fw-bold py-2">
                        UPDATE PASSWORD
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleResetFields() {
    const pass = document.getElementById("reset_password");
    const confirm = document.getElementById("reset_password_confirmation");
    
    if (pass.type === "password") {
        pass.type = "text";
        confirm.type = "text";
    } else {
        pass.type = "password";
        confirm.type = "password";
    }
}
</script>
@endsection