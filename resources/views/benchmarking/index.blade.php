{{-- Person 4 — benchmarking. Ganti placeholder dengan page sebenar. --}}
@extends('layouts.app')

@section('title', 'Cluster Benchmarking')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3">Cluster Benchmarking</h1>
        <p class="text-secondary mb-3">Purata dan perbandingan tiga cluster dengan carta.</p>
        @isset($recordId)
            <p>Preview record ID: {{ $recordId }}</p>
        @endisset
        <div class="alert alert-info mb-0">
            Starter page — Person 4. Function sebenar belum dibuat.
        </div>
    </div>
</div>
@endsection
