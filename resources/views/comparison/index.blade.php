@extends('layouts.app')
@section('title','University comparison')
@section('content')
<div class="ua-page-heading"><div><h1>University Comparison</h1><p>Compare two to four universities · {{ $period->label() }}</p></div></div>
<form method="GET" class="card p-4 mb-4">
    <div class="ua-filter mb-3">@include('partials.period-fields')</div>
    <fieldset><legend class="h6">Select 2–4 universities</legend><div class="row g-2">
        @foreach($universities as $university)<div class="col-6 col-md-4 col-xl-3"><label class="ua-compare-choice"><input type="checkbox" name="universities[]" value="{{ $university->id }}" @checked($selected->contains('id',$university->id))> <strong>{{ $university->acronym }}</strong><small class="text-secondary">{{ $university->cluster }}</small></label></div>@endforeach
    </div></fieldset>
    @if($errors->any())<div class="alert alert-danger mt-3">{{ $errors->first() }}</div>@endif
    <button class="btn btn-primary align-self-start mt-3">Compare universities</button>
</form>
@if($selected->isNotEmpty())
<div class="card p-4 mb-4"><h2 class="h5">Criteria profile</h2><div style="height:360px"><canvas id="compare-radar" role="img" aria-label="Radar comparison; exact values below"></canvas></div></div>
<div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Criterion</th>@foreach($selected as $u)<th>{{ $u->acronym }}</th>@endforeach</tr></thead><tbody>
@foreach($criteria as $key=>$criterion)<tr><th>{{ $criterion['label'] }}</th>@foreach($selected as $u)@php($value=($rankings->get($u->id)['audit'] ?? null)?->scores->firstWhere('category',$key)?->average_score)<td>{{ $value===null?'—':number_format($value,2) }}</td>@endforeach</tr>@endforeach
<tr><th>Overall index</th>@foreach($selected as $u)@php($value=($rankings->get($u->id)['audit']??null)?->overall_score)<td><strong>{{ $value===null?'—':number_format($value,2) }}</strong><div>@include('partials.stars',['score'=>$value])</div></td>@endforeach</tr>
<tr><th>Cluster average</th>@foreach($selected as $u)@php($value=$clusters->firstWhere('name',$u->cluster)['average']??null)<td>{{ $value===null?'—':number_format($value,2) }}</td>@endforeach</tr>
</tbody></table></div></div>
@else
<div class="card p-5 text-center text-secondary">Choose universities above to compare their audit scores.</div>
@endif
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
const choices=[...document.querySelectorAll('input[name="universities[]"]')];
function syncChoices(){const n=choices.filter(x=>x.checked).length;choices.forEach(x=>x.disabled=n>=4&&!x.checked)}
choices.forEach(x=>x.addEventListener('change',syncChoices));syncChoices();
@if($selected->isNotEmpty())
const compared=@json($compared);
const colors=['#2563eb','#0f766e','#a16207','#7c3aed'];
if(window.Chart)new Chart(document.getElementById('compare-radar'),{type:'radar',data:{labels:['UI/UX','Mobile','Security','Performance','Content'],datasets:compared.map((c,i)=>({label:c.name,data:c.scores,borderColor:colors[i],backgroundColor:colors[i]+'30',spanGaps:false}))},options:{responsive:true,maintainAspectRatio:false,scales:{r:{min:0,max:5}}}});
@endif
</script>
@endpush