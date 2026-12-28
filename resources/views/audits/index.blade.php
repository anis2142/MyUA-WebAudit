@extends('layouts.app')

@section('title', 'Audit History')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3">Audit History</h1>
            <p class="text-secondary mb-0">
                Manage and review university website audits.
            </p>
        </div>

        <a href="{{ route('audits.create') }}" class="btn btn-primary">
            + New Audit
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('audits.index') }}" method="GET">
                <div class="ua-filter mb-3">@include('partials.period-fields')</div>
                <div class="row g-2">

                    <div class="col-md-6">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search university name or acronym..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-4">
                        <select name="cluster" class="form-select">
                            <option value="">All Clusters</option>

                            @foreach ($clusters as $cluster)
                                <option value="{{ $cluster }}"
                                    {{ request('cluster') == $cluster ? 'selected' : '' }}>
                                    {{ $cluster }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-outline-primary">
                            Search / Filter
                        </button>
                    </div>

                </div>

                @if (request()->filled('search') || request()->filled('cluster'))
                    <div class="mt-2">
                        <a href="{{ route('audits.index') }}"
                            class="text-decoration-none">
                            Clear Filters
                        </a>
                    </div>
                @endif
            </form>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>University</th>
                            <th>Cluster</th>
                            <th>Audit Date</th>
                            <th>Overall Score</th>
                            <th>Percentage</th>
                            <th>Performance</th><th>Publication</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($audits as $audit)
                            <tr>
                                <td>
                                    <strong>{{ $audit->university->name }}</strong>
                                    <div class="small text-secondary">
                                        {{ $audit->university->acronym }}
                                    </div>
                                </td>

                                <td>{{ $audit->university->cluster }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($audit->audit_date)->format('d M Y') }}
                                </td>

                                <td>{{ number_format($audit->overall_score, 2) }}/5</td>

                                <td>{{ number_format($audit->percentage, 2) }}%</td>

                                <td>
                                    @php
                                        $tierClass = match ($audit->performance_tier) {
                                            'Exemplary' => 'success',
                                            'Good' => 'primary',
                                            'Satisfactory' => 'warning',
                                            default => 'danger',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $tierClass }}">
                                        {{ $audit->performance_tier }}
                                    </span><div>@include('partials.stars',['score'=>$audit->overall_score])</div>
                                </td>

                                <td>{{ $audit->published_at ? 'Published' : 'Private' }}</td>
                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('audits.show', $audit) }}"
                                            class="btn btn-sm btn-outline-info">
                                            View
                                        </a>

                                        <a href="{{ route('audits.edit', $audit) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('audits.destroy', $audit) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this audit?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-secondary">
                                    No audit records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $audits->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
