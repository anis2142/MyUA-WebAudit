@extends('layouts.app')
@section('title','Cluster benchmarking')
@section('content')
<div class="ua-page-heading"><div><h1>Cluster Benchmarking</h1><p>{{ $period->label() }} · {{ auth()->check() ? 'Completed audits' : 'Published results' }}</p></div><a class="btn btn-outline-primary" href="{{ route('reports.benchmarking.pdf',$period->params() + ['public'=>auth()->guest()?1:0]) }}">Export PDF</a></div>
<form method="GET" class="ua-filter card p-3 mb-4">@include('partials.period-fields')<button class="btn btn-primary">Apply session</button></form>
<div class="row g-3 mb-4">@foreach($clusters as $cluster)<div class="col-md-4"><div class="card p-4 h-100" style="border-top:4px solid {{ $cluster['color'] }}"><h2 class="h5">{{ $cluster['name'] }}</h2><div class="display-6">{{ $cluster['average']===null?'—':number_format($cluster['average'],2) }}</div><div class="text-secondary">{{ $cluster['audited'] }} of {{ $cluster['total'] }} universities audited</div></div></div>@endforeach</div>
<div class="row g-3 mb-4">
    <div class="col-xl-7"><section class="card p-3 h-100"><h2 class="h5">Criteria comparison</h2><div style="height:340px"><canvas id="cluster-bar" role="img" aria-label="Cluster criteria chart; values in matrix below"></canvas></div></section></div>
    <div class="col-xl-5"><section class="card p-3 h-100"><h2 class="h5">Performance profile</h2><div style="height:340px"><canvas id="cluster-radar" role="img" aria-label="Radar comparison of criteria"></canvas></div></section></div>
</div>
<section class="card p-3"><h2 class="h5">Benchmark matrix</h2><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Criterion</th>@foreach($clusters as $cluster)<th>{{ $cluster['name'] }}</th>@endforeach<th>Leading cluster</th></tr></thead><tbody>
@foreach($criteria as $key=>$criterion)
@php($best = $clusters->pluck('criteria.'.$key)->filter(fn($v)=>$v!==null)->max())
<tr><th>{{ $criterion['label'] }}</th>@foreach($clusters as $cluster)<td class="{{ $best!==null && $cluster['criteria'][$key]===$best ? 'fw-bold text-success':'' }}">{{ $cluster['criteria'][$key]===null?'—':number_format($cluster['criteria'][$key],2) }}</td>@endforeach<td>{{ $best===null?'Not audited':$clusters->filter(fn($c)=>$c['criteria'][$key]===$best)->pluck('name')->implode(', ') }}</td></tr>
@endforeach</tbody></table></div></section>
<p class="small text-secondary mt-3">Each university contributes equally using its latest qualifying audit in the chosen session.</p>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
const clusterData = @json($clusters);
const criteriaKeys = @json($criteriaKeys);
const labels=['UI/UX','Mobile','Security','Performance','Content'];
const datasets=clusterData.map(c=>({label:c.name,data:criteriaKeys.map(k=>c.criteria[k]),backgroundColor:c.color+'40',borderColor:c.color,borderWidth:2,spanGaps:false}));
if(window.Chart){new Chart(document.getElementById('cluster-bar'),{type:'bar',data:{labels,datasets},options:{responsive:true,maintainAspectRatio:false,scales:{y:{min:0,max:5}}}});new Chart(document.getElementById('cluster-radar'),{type:'radar',data:{labels,datasets},options:{responsive:true,maintainAspectRatio:false,scales:{r:{min:0,max:5}}}})}
</script>
@endpush