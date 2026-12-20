{{-- Person 3 — audit-management. Ganti placeholder dengan page sebenar. --}}
@extends('layouts.app')

@section('title', 'Audit History')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3">Audit History</h1>
        <p class="text-secondary mb-3">Senarai audit, search dan filter.</p>
        @isset($recordId)
            <p>Preview record ID: {{ $recordId }}</p>
        @endisset
        <div class="alert alert-info mb-0">
            Starter page — Person 3. Function sebenar belum dibuat.
        </div>
    </div>
</div>
@endsection
