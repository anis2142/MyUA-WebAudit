@extends('layouts.app')
@section('title','Analysis')
@section('content')
<div class="ua-page-heading">
    <div><h1>Analysis</h1><p>National university website performance · {{ $period->label() }} · {{ $public ? 'Published results' : 'Completed audits' }}</p></div>
    <a class="btn btn-outline-primary" href="{{ route('reports.benchmarking.pdf', $period->params() + ['public'=>$public ? 1 : 0]) }}">Export PDF</a>
</div>
<form method="GET" class="ua-filter card p-3 mb-4">@include('partials.period-fields')<button class="btn btn-primary">Apply session</button></form>
<div class="ua-metrics mb-4">
    <div class="card p-3"><span>Universities evaluated</span><strong>{{ $analysis['evaluated'] }} / {{ $analysis['total'] }}</strong></div>
    <div class="card p-3"><span>National audit index</span><strong>{{ $analysis['average'] === null ? '—' : number_format($analysis['average'],2).' / 5' }}</strong></div>
    <div class="card p-3"><span>Highest scoring university</span><strong>{{ $rows->isEmpty() ? '—' : $rows->first()['university']->acronym }}</strong><small>{{ $rows->isEmpty() ? 'No scores yet' : number_format($rows->first()['audit']->overall_score,2).' / 5' }}</small></div>
</div>
@if($rows->isNotEmpty())
<div class="row g-3 mb-4">
    <div class="col-xl-7">
        <section class="card p-4 h-100">
            <h2 class="h5 mb-3">Average score by criterion</h2>
            <div style="height:300px"><canvas id="criteria-average-chart" role="img" aria-label="National average score for each of the five audit criteria; exact scores in the table below"></canvas></div>
        </section>
    </div>
    <div class="col-xl-5">
        <section class="card p-4 h-100">
            <h2 class="h5 mb-3">Performance tier distribution</h2>
            <div style="height:240px"><canvas id="tier-chart" role="img" aria-label="Number of evaluated universities in each performance tier"></canvas></div>
            <div class="mt-3">
                @foreach($analysis['tiers'] as $tier)
                    <div class="d-flex justify-content-between gap-2 border-bottom py-2 small"><span>{{ $tier['label'] }}</span><strong>{{ $tier['count'] }}</strong></div>
                @endforeach
            </div>
        </section>
    </div>
</div>
@else
<div class="card p-5 text-center mb-4"><h2 class="h5">{{ $public ? 'No published results' : 'No completed audits' }}</h2><p class="text-secondary mb-0">Analysis will appear when qualifying audit scores are available for this session.</p></div>
@endif
<section class="card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div><h2 class="h5 mb-1">Criterion performance</h2><p class="text-secondary mb-0">National average and the highest-scoring universities for each criterion.</p></div>
        <a href="{{ route('comparison.index', $period->params()) }}" class="btn btn-outline-primary">Compare universities</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Criterion</th><th>National average / 5</th><th>Highest score / 5</th><th>Leading universities</th></tr></thead>
            <tbody>
                @foreach($analysis['criteria'] as $key=>$criterion)
                <tr>
                    <th scope="row">{{ $criterion['label'] }}</th>
                    <td>{{ $criterion['average']===null ? '—' : number_format($criterion['average'],2) }}</td>
                    <td>{{ $criterion['best']===null ? '—' : number_format($criterion['best'],2) }}</td>
                    <td>{{ empty($criterion['leaders']) ? '—' : implode(', ', $criterion['leaders']) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
<p class="small text-secondary">Each university contributes its latest qualifying audit in the selected session. Missing evaluations are excluded; tied leaders are all shown.</p>
@endsection
@push('scripts')
@if($rows->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
const criterionValues = @json($analysis['criteria']);
const performanceTiers = @json($analysis['tiers']);
const shortLabels = {ui_ux:'UI/UX', mobile:'Mobile', security:'Security', performance:'Performance', content:'Content'};
if(window.Chart){
    new Chart(document.getElementById('criteria-average-chart'), {
        type:'bar',
        data:{labels:Object.keys(criterionValues).map(key=>shortLabels[key] || criterionValues[key].label),datasets:[{label:'National average / 5',data:Object.values(criterionValues).map(item=>item.average),backgroundColor:'#2563eb',borderRadius:6}]},
        options:{indexAxis:'y',responsive:true,maintainAspectRatio:false,scales:{x:{min:0,max:5,ticks:{stepSize:1}}},plugins:{legend:{display:false}}}
    });
    new Chart(document.getElementById('tier-chart'), {
        type:'doughnut',
        data:{labels:performanceTiers.map(t=>t.label),datasets:[{data:performanceTiers.map(t=>t.count),backgroundColor:['#15803d','#2563eb','#ca8a04','#b91c1c'],borderWidth:2,borderColor:'#fff'}]},
        options:{responsive:true,maintainAspectRatio:false,cutout:'65%',plugins:{legend:{display:false}}}
    });
}
</script>
@endif
@endpush
