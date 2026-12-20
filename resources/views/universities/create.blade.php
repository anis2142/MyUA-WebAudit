{{-- Person 5 — university-management. Ganti placeholder dengan page sebenar. --}}
@extends('layouts.app')

@section('title', 'Add University')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3">Add University</h1>
        <p class="text-secondary mb-3">Borang tambah universiti.</p>
        @isset($recordId)
            <p>Preview record ID: {{ $recordId }}</p>
        @endisset
        <div class="alert alert-info mb-0">
            Starter page — Person 5. Function sebenar belum dibuat.
        </div>
    </div>
</div>
@endsection
