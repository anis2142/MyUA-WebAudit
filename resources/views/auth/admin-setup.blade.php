@extends('layouts.app')

@section('title', 'Set up admin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <img class="d-block mx-auto mb-3" src="{{ asset('images/myua-logo.webp') }}" alt="MyUA WebAudit logo" width="110" height="110">
                    <h1 class="h3 text-center mb-2">Set up administrator</h1>
                    <p class="text-secondary text-center mb-4">Create the first administrator for your local installation using your current account.</p>
                    <div class="border rounded-3 bg-light p-3 mb-3">
                        <div class="small text-secondary">Current account</div>
                        <strong>{{ $user->name }}</strong>
                        <div>{{ $user->email }}</div>
                        <div class="mt-2"><span class="badge text-bg-secondary">Auditor</span> <span aria-hidden="true">&rarr;</span> <span class="badge text-bg-primary">Admin</span></div>
                    </div>
                    <form method="POST" action="{{ route('admin.setup.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="setup-password" class="form-label">Confirm your current password</label>
                            <input type="password" name="password" id="setup-password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <p class="small text-secondary">An administrator can publish audit results and manage users and universities. This one-time setup is disabled when an administrator exists.</p>
                        <button class="btn btn-primary w-100" type="submit">Create administrator</button>
                        <a class="btn btn-outline-secondary w-100 mt-2" href="{{ route('dashboard.index') }}">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
