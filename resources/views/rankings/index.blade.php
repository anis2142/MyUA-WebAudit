@extends('layouts.app')
@section('title', $public ? 'Public results' : 'National ranking')
@section('content')
<div class="ua-page-heading">
    <div><h1>{{ $public ? 'Public Audit Results' : 'National Rankings' }}</h1><p>{{ $public ? 'Published website audit scores' : 'Latest completed audit for each university' }} · {{ $period->label() }}</p></div>
    <a class="btn btn-outline-primary" href="{{ route('reports.benchmarking.pdf', $period->params() + ['public'=>$public ? 1 : 0]) }}">Export PDF</a>
</div>
<div class="ua-metrics mb-4">
    <div class="card p-3"><span>Universities evaluated</span><strong>{{ $all->count() }} / {{ $clusters->sum('total') }}</strong></div>
    <div class="card p-3"><span>National index</span><strong>{{ $all->isEmpty() ? '—' : number_format($all->avg('audit.overall_score'), 2) . ' / 5' }}</strong></div>
    @foreach($clusters as $cluster)<div class="card p-3"><span>{{ $cluster['name'] }}</span><strong>{{ $cluster['average'] === null ? '—' : number_format($cluster['average'], 2) }}</strong><small>{{ $cluster['audited'] }}/{{ $cluster['total'] }} audited</small></div>@endforeach
</div>
<form method="GET" class="card p-3 ua-filter mb-4">
    @include('partials.period-fields')
    <div><label class="form-label" for="search">University</label><input class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Name or acronym"></div>
    <div><label class="form-label" for="cluster">Cluster</label><select class="form-select" id="cluster" name="cluster"><option value="">All clusters</option>@foreach(config('audit.clusters') as $cluster)<option @selected(request('cluster') === $cluster)>{{ $cluster }}</option>@endforeach</select></div>
    <div><label class="form-label" for="tier">Performance</label><select class="form-select" name="tier" id="tier"><option value="">All tiers</option>@foreach(['Exemplary','Good','Satisfactory','Needs Improvement'] as $tier)<option @selected(request('tier') === $tier)>{{ $tier }}</option>@endforeach</select></div>
    <button class="btn btn-primary">Filter</button>
</form>
@if($rows->isNotEmpty())
<section class="card p-4 mb-4"><h2 class="h5">Website audit index</h2>
<div style="height:{{ max(220, $rows->count()*34+50) }}px"><canvas id="national-chart" role="img" aria-label="University scores; exact values are in the table below"></canvas></div></section>
@endif
<section class="card p-3">
<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>National rank</th><th>University</th><th>Cluster</th><th>Cluster rank</th><th>UI/UX</th><th>Mobile</th><th>Security</th><th>Performance</th><th>Content</th><th>Index / 5</th><th>Percentage</th><th>Rating</th><th>Tier</th></tr></thead><tbody>
@forelse($rows as $row)
<tr><td><strong>#{{ $row['national_rank'] }}</strong></td><td><a href="{{ route('universities.show', ['university'=>$row['university']] + $period->params()) }}"><strong>{{ $row['university']->acronym }}</strong></a><div class="small text-secondary">{{ $row['university']->name }}</div></td><td>{{ $row['university']->cluster }}</td><td>#{{ $row['cluster_rank'] }}</td>@foreach(array_keys(config('audit.criteria')) as $key)<td>{{ number_format($row['audit']->scores->firstWhere('category',$key)->average_score,2) }}</td>@endforeach<td>{{ number_format($row['audit']->overall_score,2) }}</td><td>{{ number_format($row['audit']->percentage,2) }}%</td><td>@include('partials.stars',['score'=>$row['audit']->overall_score])</td><td>{{ $row['audit']->performance_tier }}</td></tr>
@empty<tr><td colspan="13" class="text-center text-secondary py-5">{{ $public ? 'No published results for this session.' : 'No matching completed audits.' }}</td></tr>@endforelse
</tbody></table></div></section>
<p class="small text-secondary mt-3">Missing evaluations are excluded from averages. Rankings are calculated before filters are applied. Stars represent the rounded score, not a separate assessment.</p>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
const rankingRows = @json($chartRows);
if(window.Chart && document.getElementById('national-chart')) new Chart(document.getElementById('national-chart'),{type:'bar',data:{labels:rankingRows.map(r=>r.label),datasets:[{label:'Index / 5',data:rankingRows.map(r=>r.score),backgroundColor:rankingRows.map(r=>r.color),borderRadius:5}]},options:{indexAxis:'y',responsive:true,maintainAspectRatio:false,scales:{x:{min:0,max:5}},plugins:{legend:{display:false}}}});
</script>
@endpush