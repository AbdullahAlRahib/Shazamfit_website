@extends('layouts.account')
@section('title', $title)

@section('account-content')
<div class="card-dark p-5 text-center">
    <div style="width:70px;height:70px;border-radius:50%;background:rgba(232,0,13,.08);display:flex;align-items:center;justify-content:center;margin:0 auto 1.2rem">
        <i class="bi {{ $icon }}" style="font-size:1.8rem;color:var(--primary)"></i>
    </div>
    <h4 style="font-family:'Bebas Neue';font-size:1.8rem;letter-spacing:1px">{{ $title }}</h4>
    <p class="text-muted mt-2" style="max-width:420px;margin:0 auto">{{ $description }}</p>
    <span class="badge mt-3" style="background:#2a2a2a;color:#999;font-size:.7rem;letter-spacing:.5px">COMING SOON</span>
</div>
@endsection
