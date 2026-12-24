{{-- Person 1 — core-system. Ganti placeholder dengan page sebenar. --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3">Dashboard - Anis GitHub Practice</h1>
        <p class="text-secondary mb-3">Ringkasan jumlah universiti, audit dan prestasi.</p>
        @isset($recordId)
            <p>Preview record ID: {{ $recordId }}</p>
        @endisset
        <div class="alert alert-info mb-0">
            Starter page — Person 1. Function sebenar belum dibuat.
        </div>
    </div>
</div>
@endsection
