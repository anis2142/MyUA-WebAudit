{{-- Person 5 — university-management. Ganti placeholder dengan page sebenar. --}}
@extends('layouts.app')

@section('title', 'University Details')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3">University Details</h1>
        <p class="text-secondary mb-3">Maklumat universiti dan rekod audit.</p>
        @isset($recordId)
            <p>Preview record ID: {{ $recordId }}</p>
        @endisset
        <div class="alert alert-info mb-0">
            Starter page — Person 5. Function sebenar belum dibuat.
        </div>
    </div>
</div>
@endsection
