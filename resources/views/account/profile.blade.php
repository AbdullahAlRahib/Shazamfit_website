@extends('layouts.account')
@section('title', 'My Profile')

@section('account-content')
<div class="card-dark p-4 text-center mb-4" style="max-width:520px">
    <div style="position:relative;display:inline-block;margin-bottom:1rem">
        @if(Auth::user()->image && file_exists(storage_path('app/public/' . Auth::user()->image)))
            <img src="{{ asset('storage/' . Auth::user()->image) }}"
                 style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid var(--primary)">
        @else
            <div style="width:100px;height:100px;border-radius:50%;background:var(--surface2);border:3px solid var(--primary);display:flex;align-items:center;justify-content:center;font-size:2.5rem;color:var(--primary)">
                <i class="bi bi-person-fill"></i>
            </div>
        @endif
    </div>
    <h5 class="mb-0">{{ Auth::user()->name }}</h5>
    <p class="text-muted small mb-1">{{ Auth::user()->email }}</p>
    @if(Auth::user()->phone)
    <p class="text-muted small mb-2"><i class="bi bi-telephone me-1"></i>{{ Auth::user()->phone }}</p>
    @endif
    @if(Auth::user()->is_admin)
    <span class="badge" style="background:var(--gold);color:#000;font-size:.75rem">Admin</span>
    @endif
</div>

<div class="card-dark p-4" style="max-width:520px">
    <h6 style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:1px" class="mb-3">
        <i class="bi bi-pencil me-2" style="color:var(--primary)"></i>Edit Profile
    </h6>
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label class="form-label">Profile Picture</label>
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Full Name *</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', Auth::user()->name) }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Email *</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', Auth::user()->email) }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="form-label">Phone</label>
            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                   value="{{ old('phone', Auth::user()->phone) }}" placeholder="01XXXXXXXXX">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-check-circle me-2"></i>Update Profile
        </button>
    </form>
</div>
@endsection
