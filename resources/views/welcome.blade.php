@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-5">
        <h1>MyUA-WebAudit</h1>
        <p>Malaysian Public University Website Audit & Benchmarking System</p>
        <p class="text-secondary">Starter project — select a module from the navigation to preview its page. Features are not implemented yet.</p>
        <a class="btn btn-primary" href="{{ route('dashboard.index') }}">Get Started</a>
    </div>
</div>
@endsection
