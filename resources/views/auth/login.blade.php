
@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <img class="d-block mx-auto mb-3" src="{{ asset('images/myua-logo.webp') }}" alt="MyUA WebAudit logo" width="124" height="124">
                    <h1 class="h3 text-center mb-2">Welcome Back</h1>
                    <p class="text-secondary text-center mb-4">
                        Login to your MyUA WebAudit account.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <fieldset class="mb-3">
                            <legend class="form-label fs-6 fw-semibold">Login as</legend>
                            <div class="row g-2 ua-login-roles">
                                <div class="col-6">
                                    <input class="btn-check" type="radio" name="role" id="role-auditor" value="auditor" autocomplete="off" required @checked(old('role', 'auditor') === 'auditor')>
                                    <label class="btn btn-outline-primary w-100 py-2" for="role-auditor">Auditor</label>
                                </div>
                                <div class="col-6">
                                    <input class="btn-check" type="radio" name="role" id="role-admin" value="admin" autocomplete="off" required @checked(old('role') === 'admin')>
                                    <label class="btn btn-outline-primary w-100 py-2" for="role-admin">Admin</label>
                                </div>
                            </div>
                            @error('role')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </fieldset>

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="Enter your email"
                                required
                                autofocus
                            >

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Enter your password"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>
                    </form>

                    @if ($canSetUpAdmin)
                        <div class="border rounded-3 bg-light p-3 mt-3 small">
                            <strong>First administrator?</strong>
                            <p class="mb-0 mt-1">Sign in as Auditor or register an account, then choose <strong>Set up admin</strong> in the sidebar. Available only on this local installation before an admin exists.</p>
                        </div>
                    @endif

                    <p class="text-center mt-4 mb-0">
                        Don't have an account?
                        <a href="{{ route('register') }}">Register here</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
