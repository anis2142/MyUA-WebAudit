{{-- Person 3 — audit-management. Ganti placeholder dengan page sebenar. --}}
@extends('layouts.app')

@section('title', 'New Website Audit')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3">New Website Audit</h1>
        <p class="text-secondary mb-3">Borang 15 soalan, skor 1–5, tarikh dan nota.</p>
        @isset($recordId)
            <p>Preview record ID: {{ $recordId }}</p>
        @endisset
        <div class="alert alert-info mb-0">
            Starter page — Person 3. Function sebenar belum dibuat.
        </div>
    </div>
</div>
@endsection
