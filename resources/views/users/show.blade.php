
@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('users.index') }}" class="text-decoration-none">
            &larr; Back to User Management
        </a>

        <h1 class="h3 mt-3 mb-1">User Details</h1>
        <p class="text-secondary mb-0">
            View the selected user's account information.
        </p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <div class="mb-4">
                <label class="form-label text-secondary">Full Name</label>
                <h5>{{ $user->name }}</h5>
            </div>

            <hr>

            <div class="mb-4">
                <label class="form-label text-secondary">Email Address</label>
                <h5>{{ $user->email }}</h5>
            </div>

            <hr>

            <div class="mb-4">
                <label class="form-label text-secondary">Account Role</label>
                <div>
                    @if ($user->role === 'admin')
                        <span class="badge bg-primary">Admin</span>
                    @else
                        <span class="badge bg-secondary">Auditor</span>
                    @endif
                </div>
            </div>

            <hr>

            <div class="mb-4">
                <label class="form-label text-secondary">Registered Date</label>
                <p class="mb-0">
                    {{ $user->created_at->format('d M Y, h:i A') }}
                </p>
            </div>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('users.edit', $user->id) }}"
                   class="btn btn-primary">
                    Edit User
                </a>

                <a href="{{ route('users.index') }}"
                   class="btn btn-outline-secondary">
                    Back
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
