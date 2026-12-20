{{-- Person 1 — core-system. Ganti placeholder dengan page sebenar. --}}
@extends('layouts.app')

@section('title', 'National & Cluster Ranking')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3">National & Cluster Ranking</h1>
        <p class="text-secondary mb-3">Ranking, carian universiti, cluster dan performance tier.</p>
        @isset($recordId)
            <p>Preview record ID: {{ $recordId }}</p>
        @endisset
        <div class="alert alert-info mb-0">
            Starter page — Person 1. Function sebenar belum dibuat.
        </div>
    </div>
</div>
@endsection
