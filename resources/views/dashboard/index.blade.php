@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
<div class="ua-dashboard">
    <section class="ua-hero" aria-labelledby="dashboard-title">
        <div>
            <h1 id="dashboard-title">National Audit Dashboard</h1>
            <p>Monitor website quality and audit progress across Malaysia's public universities.</p>
        </div>
        @if ($totalAudits > 0)
            <a href="{{ route('audits.create') }}" class="btn btn-primary ua-hero-action">
                <span aria-hidden="true">+</span> New Audit
            </a>
        @endif
    </section>

    <form method="GET" class="ua-filter card p-3">
        @include('partials.period-fields')
        <button class="btn btn-primary">Apply session</button>
    </form>
    <div class="ua-session-strip">
        @foreach($sessionProgress as $item)
        <a class="ua-session-card {{ $period->session===$item['session']?'selected':'' }}" href="{{ route('dashboard.index',['year'=>$period->year,'session'=>$item['session']]) }}">
            <span><strong>Session {{ $item['session'] }}</strong><small>{{ $item['session']===1?'January – June':'July – December' }}</small></span>
            <span><strong>{{ $item['completed'] }} / {{ $item['total'] }}</strong><small>universities audited</small></span>
        </a>
        @endforeach
    </div>
    <div class="ua-stat-grid">
        <article class="ua-stat">
            <div class="ua-stat-top">
                <span class="ua-stat-label">Public universities</span>
            </div>
            <div class="ua-stat-value">{{ number_format($totalUniversities) }}</div>
            <a href="{{ route('universities.index') }}" class="ua-stat-link">University directory &rarr;</a>
        </article>

        <article class="ua-stat">
            <div class="ua-stat-top">
                <span class="ua-stat-label">Universities audited</span>
            </div>
            <div class="ua-stat-value">{{ $auditedUniversities }}<span class="ua-stat-unit"> / {{ $totalUniversities }}</span></div>
            <div class="ua-progress" role="progressbar" aria-label="University audit coverage" aria-valuenow="{{ $coverage }}" aria-valuemin="0" aria-valuemax="100">
                <div style="width: {{ $coverage }}%; background: #0f766e"></div>
            </div>
            <p class="ua-stat-note">{{ $auditedUniversities > 0 ? $coverage . '% coverage' : 'Not audited yet' }}</p>
        </article>

        <article class="ua-stat">
            <div class="ua-stat-top">
                <span class="ua-stat-label">Audit records</span>
            </div>
            <div class="ua-stat-value">{{ number_format($totalAudits) }}</div>
            <a href="{{ route('audits.index') }}" class="ua-stat-link">My audit history &rarr;</a>
        </article>

        <article class="ua-stat ua-index-stat">
            <div class="ua-stat-top">
                <span class="ua-stat-label">National audit index</span>
                <span class="ua-index-info">
                    <button type="button" class="ua-info-trigger" aria-label="How the national audit index is calculated" aria-describedby="national-index-tip">i</button>
                    <span id="national-index-tip" class="ua-info-tooltip" role="tooltip">The latest complete audit of each university contributes equally. Universities without a complete audit are excluded from the average.</span>
                </span>
            </div>
            <div class="ua-stat-value">
                @if ($nationalIndex !== null)
                    {{ number_format($nationalIndex, 2) }}<span class="ua-stat-unit"> / 5.00</span>
                @else
                    <span class="ua-unavailable" aria-label="Not audited yet">—</span>
                @endif
            </div>
            <p class="ua-stat-note">{{ $nationalIndex !== null ? number_format($nationalIndex / 5 * 100, 2) . '% national average' : 'Not audited yet' }}</p>
        </article>
    </div>

    <div class="ua-overview-grid">
        <section class="ua-panel ua-performance-panel" aria-labelledby="ranking-title">
            <div class="ua-panel-heading">
                <div>
                    <h2 id="ranking-title">University performance</h2>
                    <p>Latest completed audit per university · score out of 5</p>
                </div>
            </div>

            @if ($rankings->isEmpty())
                <div class="ua-empty">
                    <span class="ua-empty-chart" aria-hidden="true"><i></i><i></i><i></i></span>
                    <h3>No completed audits</h3>
                    <p>University scores will appear here once an audit with all five criteria has been saved.</p>
                    @if ($totalAudits === 0)
                        <a href="{{ route('audits.create') }}" class="btn btn-primary">Create an audit</a>
                    @endif
                </div>
            @else
                <div class="ua-legend" aria-label="Cluster colours">
                    @foreach ($clusters as $cluster)
                        <span><i style="background-color: {{ $cluster['color'] }}"></i>{{ $cluster['name'] }}</span>
                    @endforeach
                </div>
                <div id="ua-ranking-chart" class="ua-chart-area" style="height: {{ max(240, $rankings->count() * 31 + 50) }}px" hidden>
                    <canvas id="ua-ranking-canvas"
                        role="img"
                        aria-label="University website audit index by cluster, with values from one to five. The ranking table contains the exact values."
                        data-ranking="{{ json_encode($chartData, JSON_THROW_ON_ERROR) }}"></canvas>
                </div>
                <details class="ua-ranking-details mt-3" id="ua-ranking-fallback" open>
                    <summary>View ranking table</summary>
                    <div class="table-responsive mt-2">
                    <table class="table ua-ranking-table align-middle mb-0">
                        <caption class="caption-top">National university ranking</caption>
                        <thead><tr><th scope="col">Rank</th><th scope="col">University</th><th scope="col">Cluster</th><th scope="col" class="text-end">Index / 5</th></tr></thead>
                        <tbody>
                            @foreach ($rankings as $row)
                                <tr>
                                    <td>{{ $row['national_rank'] }}</td>
                                    <td><strong>{{ $row['university']->acronym }}</strong><small>{{ $row['university']->name }}</small></td>
                                    <td>{{ $row['university']->cluster }}</td>
                                    <td class="text-end">{{ number_format($row['audit']->overall_score, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </details>
            @endif
        </section>

        <section class="ua-panel ua-clusters-panel" aria-labelledby="cluster-title">
            <div class="ua-panel-heading">
                <div>
                    <h2 id="cluster-title">Cluster overview</h2>
                    <p>Coverage and average index</p>
                </div>
                <a class="ua-panel-link" href="{{ route('benchmarking.index', $period->params()) }}">Compare &rarr;</a>
            </div>

            <div class="ua-cluster-list">
                @foreach ($clusters as $cluster)
                    <article class="ua-cluster">
                        <div class="ua-cluster-heading">
                            <h3><i style="background: {{ $cluster['color'] }}" aria-hidden="true"></i>{{ $cluster['name'] }}</h3>
                            <span class="ua-cluster-index">
                                @if ($cluster['average'] !== null)
                                    {{ number_format($cluster['average'], 2) }} <small>/ 5</small>
                                @else
                                    <span class="ua-unavailable" aria-label="Not audited yet">—</span>
                                @endif
                            </span>
                        </div>
                        <div class="ua-ring" style="--ring-color: {{ $cluster['color'] }}; --ring-progress: {{ max(0, min(100, $cluster['coverage'])) }}%;" role="progressbar" aria-label="{{ $cluster['name'] }} audit coverage" aria-valuenow="{{ $cluster['coverage'] }}" aria-valuemin="0" aria-valuemax="100">
                            <span>{{ $cluster['coverage'] }}%<small>coverage</small></span>
                        </div>
                        <p>
                            @if ($cluster['audited'] > 0)
                                <span>{{ $cluster['audited'] }} of {{ $cluster['total'] }} universities audited</span>

                            @else
                                <span>{{ $cluster['total'] }} {{ $cluster['total'] === 1 ? 'university' : 'universities' }}</span>
                                <span class="ua-not-audited">Not audited yet</span>
                            @endif
                        </p>
                    </article>
                @endforeach
            </div>
        </section>

    <section class="ua-panel ua-recent-panel" aria-labelledby="recent-title">
        <div class="ua-panel-heading">
            <div>
                <h2 id="recent-title">My recent audits</h2>
                <p>Your five most recent audit records</p>
            </div>
            <a class="ua-panel-link" href="{{ route('audits.index') }}">View history &rarr;</a>
        </div>
        @if ($recentAudits->isEmpty())
            <div class="ua-recent-empty">
                <p>You have not submitted any audits yet.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table ua-recent-table align-middle mb-0">
                    <thead>
                        <tr><th scope="col">University</th><th scope="col">Audit date</th><th scope="col">Index / 5</th><th scope="col">Performance tier</th><th scope="col"><span class="visually-hidden">Action</span></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($recentAudits as $audit)
                            @php
                                $tierClass = match ($audit->performance_tier) {
                                    'Exemplary' => 'ua-tier-exemplary',
                                    'Good' => 'ua-tier-good',
                                    'Satisfactory' => 'ua-tier-satisfactory',
                                    'Needs Improvement' => 'ua-tier-needs',
                                    default => 'ua-tier-neutral',
                                };
                            @endphp
                            <tr>
                                <td><strong>{{ $audit->university->acronym }}</strong><small>{{ $audit->university->name }}</small></td>
                                <td>{{ \Illuminate\Support\Carbon::parse($audit->audit_date)->format('d M Y') }}</td>
                                <td>
                                    @if ($audit->overall_score >= 1)
                                        {{ number_format($audit->overall_score, 2) }} @include('partials.stars', ['score'=>$audit->overall_score])
                                    @else
                                        <span class="ua-unavailable" aria-label="Score not available">—</span>
                                    @endif
                                </td>
                                <td><span class="ua-tier {{ $tierClass }}">{{ $audit->performance_tier ?? 'Pending' }}</span></td>
                                <td class="text-end"><a href="{{ route('audits.show', $audit->id) }}" class="ua-panel-link" aria-label="View audit for {{ $audit->university->acronym }}">View &rarr;</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
    </div>
</div>
@endsection

@push('scripts')
@if ($rankings->isNotEmpty())
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
@endif
@endpush
