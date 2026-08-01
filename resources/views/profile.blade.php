@extends('layouts.app')

@section('content')

<h2>My Profile</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <input class="form-control mb-2" name="name" value="{{ auth()->user()->name }}">
    <input class="form-control mb-2" name="email" value="{{ auth()->user()->email }}">

    <input type="file" name="image" class="form-control mb-2">

    <button class="btn btn-danger">Update</button>
</form>

@endsection