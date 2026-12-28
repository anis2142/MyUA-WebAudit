@extends('layouts.app')

@section('title', 'Audit Details')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3">Audit Details</h1>
            <p class="text-secondary mb-0">
                Complete university website audit report.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-primary" href="{{ route('reports.audits.pdf',$audit) }}">Export PDF</a>
            <a href="{{ route('audits.edit', $audit) }}"
                class="btn btn-primary">
                Edit Audit
            </a>

            <a href="{{ route('audits.index') }}"
                class="btn btn-outline-secondary">
                Back
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card p-3 mb-4 d-flex flex-row flex-wrap justify-content-between align-items-center gap-2">
        <div><strong>{{ $audit->session_label }}</strong> · {{ $audit->published_at ? 'Published result' : 'Private result' }}<br><small class="text-secondary">Editing an audit returns it to private status.</small></div>
        @if(auth()->user()->role==='admin')
        <form method="POST" action="{{ route('audits.publication',$audit) }}">@csrf<input type="hidden" name="publish" value="{{ $audit->published_at ? 0 : 1 }}"><button class="btn btn-{{ $audit->published_at?'outline-secondary':'primary' }}">{{ $audit->published_at?'Unpublish':'Publish result' }}</button></form>
        @endif
    </div>
    {{-- Audit information --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Audit Information</h2>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>University:</strong>
                    <p class="mb-0">{{ $audit->university->name }}
                        ({{ $audit->university->acronym }})
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Cluster:</strong>
                    <p class="mb-0">{{ $audit->university->cluster }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Audit Date:</strong>
                    <p class="mb-0">
                        {{ \Carbon\Carbon::parse($audit->audit_date)->format('d M Y') }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Auditor:</strong>
                    <p class="mb-0">{{ $audit->user->name }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Overall results --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Overall Audit Results</h2>

            <div class="row text-center">
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <p class="text-secondary mb-1">Overall Score</p>
                        <h2 class="mb-0">
                            {{ number_format($audit->overall_score, 2) }}/5
                        </h2><div>@include('partials.stars',['score'=>$audit->overall_score])</div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <p class="text-secondary mb-1">Percentage</p>
                        <h2 class="mb-0">
                            {{ number_format($audit->percentage, 2) }}%
                        </h2>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <p class="text-secondary mb-1">Performance Tier</p>
                        <h2 class="h4 mb-0">
                            {{ $audit->performance_tier }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Category scores and questions --}}
    @foreach ($criteria as $key => $category)
        @php
            $categoryScore = $audit->scores->firstWhere('category', $key);
        @endphp

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">
                        {{ $loop->iteration }}. {{ $category['label'] }}
                    </h2>

                    <span class="badge bg-primary">
                        Average:
                        {{ $categoryScore ? number_format($categoryScore->average_score, 2).'/5' : '—' }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 75%">Audit Question</th>
                                <th class="text-center">Score</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($category['items'] as $index => $question)
                                @php
                                    $scoreField = 'score_' . ($index + 1);
                                @endphp

                                <tr>
                                    <td>{{ $question }}</td>
                                    <td class="text-center fw-semibold">
                                        {{ $categoryScore?->{$scoreField} ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="small text-secondary">Cluster criterion average: {{ $criterionAverages[$key]===null?'—':number_format($criterionAverages[$key],2).'/5' }}</p>
                <div class="mt-3">
                    <strong>Comments / Notes:</strong>
                    <p class="text-secondary mb-0">
                        {{ $categoryScore?->notes ?: 'No comments provided.' }}
                    </p>
                </div>

            </div>
        </div>
    @endforeach

    {{-- Cluster comparison --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Cluster Average Comparison</h2>

            <p class="text-secondary">
                Comparison with the average overall score of universities
                in the {{ $audit->university->cluster }} cluster.
            </p>

            <div class="row">
                <div class="col-md-6 mb-2">
                    <strong>This University's Score</strong>
                    <p class="h4 mb-0">
                        {{ number_format($audit->overall_score, 2) }}/5
                    </p>
                </div>

                <div class="col-md-6 mb-2">
                    <strong>Cluster Average</strong>
                    <p class="h4 mb-0">
                        {{ isset($clusterAverage) && $clusterAverage !== null
                            ? number_format($clusterAverage, 2) . '/5'
                            : 'Not available' }}
                    </p>
                </div>
            </div>

            @if (isset($clusterAverage) && $clusterAverage !== null)
                <p class="mt-3 mb-0">
                    @if ($audit->overall_score > $clusterAverage)
                        This university is performing above its cluster average.
                    @elseif ($audit->overall_score < $clusterAverage)
                        This university is performing below its cluster average.
                    @else
                        This university is performing at the cluster average.
                    @endif
                </p>
            @else
                <p class="text-secondary mt-3 mb-0">
                    Cluster comparison is unavailable because there are
                    no completed audit records for this cluster in this session.
                </p>
            @endif
        </div>
    </div>

</div>
@endsection
