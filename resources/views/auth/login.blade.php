{{-- Person 2 — authentication. Ganti placeholder dengan page sebenar. --}}
@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3">Login to MyUA WebAudit</h1>
        <p class="text-secondary mb-3">Borang login dan validation.</p>
        @isset($recordId)
            <p>Preview record ID: {{ $recordId }}</p>
        @endisset
        <div class="alert alert-info mb-0">
            Starter page — Person 2. Function sebenar belum dibuat.
        </div>
    </div>
</div>
@endsection
