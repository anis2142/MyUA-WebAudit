@extends('layouts.app')
@section('title','University comparison')

@push('styles')
<style>
.ua-compare-picker { border:1px solid #dae2ec; border-radius:12px; background:#fff; }
.ua-compare-picker > summary { display:flex; justify-content:space-between; align-items:center; gap:12px; cursor:pointer; padding:12px 14px; list-style:none; font-weight:600; }
.ua-compare-picker > summary::-webkit-details-marker { display:none; }
.ua-compare-picker > summary:focus-visible { outline:2px solid #2563eb; outline-offset:3px; border-radius:10px; }
.ua-compare-picker > summary::after { content:""; width:9px; height:9px; border-right:2px solid currentColor; border-bottom:2px solid currentColor; transform:rotate(45deg); flex-shrink:0; margin-right:3px; }
.ua-compare-picker[open] > summary::after { transform:rotate(225deg); }
.ua-compare-options { max-height:320px; overflow-y:auto; overscroll-behavior:contain; padding:4px; }
.ua-compare-options .ua-compare-choice { height:100%; }
.ua-compare-options .ua-compare-choice small { overflow-wrap:anywhere; }
.ua-compare-options .ua-compare-choice input { flex-shrink:0; accent-color:#2563eb; }
.ua-compare-selection { display:flex; flex-wrap:wrap; gap:7px; }
.ua-compare-selection .badge { background:#e8f0fa; color:#1e3a5f; font-size:.85rem; padding:7px 11px; border:1px solid #d1dfef; }
@media (max-width:575.98px) {
    .ua-compare-options { max-height:min(270px,42vh); }
    .ua-compare-options .ua-compare-choice { padding:8px; gap:5px; font-size:.9rem; }
    .ua-compare-options .ua-compare-choice small { margin-left:0; font-size:.8rem; line-height:1.4; }
}
</style>
@endpush

@section('content')
<div class="ua-page-heading"><div><h1>University Comparison</h1><p>Compare two to four universities · {{ $period->label() }}</p></div></div>
<form method="GET" class="card p-3 p-md-4 mb-4" id="university-comparison-form">
    <div class="ua-filter mb-3">@include('partials.period-fields')</div>
    <fieldset>
        <legend class="h6">Select 2–4 universities</legend>
        <div class="ua-compare-selection mb-2" id="compare-selected" aria-live="polite">
            @forelse($selected as $university)
                <span class="badge">{{ $university->acronym }}</span>
            @empty
                <span class="text-secondary small">No universities selected</span>
            @endforelse
        </div>
        <details id="university-choices" class="ua-compare-picker" @if($selected->isEmpty() || $errors->any()) open @endif>
            <summary>
                <span id="compare-picker-label">{{ $selected->isEmpty() ? 'Choose universities' : 'Change universities' }}</span>
                <span class="ms-auto text-secondary small" id="compare-picker-count">{{ $selected->count() }}/4 selected</span>
            </summary>
            <div class="px-2 px-md-3 pb-3">
                <div class="ua-compare-options">
                    <div class="row g-2">
                        @foreach($universities as $university)
                            <div class="col-6 col-md-4 col-xl-3">
                                <label class="ua-compare-choice">
                                    <input type="checkbox" name="universities[]" value="{{ $university->id }}" data-acronym="{{ $university->acronym }}" @checked($selected->contains('id',$university->id))>
                                    <strong>{{ $university->acronym }}</strong>
                                    <small class="text-secondary">{{ $university->name }}</small>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </details>
        <p class="text-danger small mt-2 mb-0" id="compare-selection-error" role="alert" hidden>Select at least two universities.</p>
    </fieldset>
    @if($errors->any())<div class="alert alert-danger mt-3">{{ $errors->first() }}</div>@endif
    <button type="submit" class="btn btn-primary align-self-start mt-3">Compare universities</button>
</form>
@if($selected->isNotEmpty())
<div class="card p-4 mb-4"><h2 class="h5">Criteria profile</h2><div style="height:360px"><canvas id="compare-radar" role="img" aria-label="Radar comparison; exact values below"></canvas></div></div>
<div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Criterion</th>@foreach($selected as $u)<th>{{ $u->acronym }}</th>@endforeach</tr></thead><tbody>
@foreach($criteria as $key=>$criterion)
    <tr><th>{{ $criterion['label'] }}</th>
        @foreach($selected as $u)
            @php
                $value = ($rankings->get($u->id)['audit'] ?? null)?->scores->firstWhere('category', $key)?->average_score;
            @endphp
            <td>{{ $value===null?'—':number_format($value,2) }}</td>
        @endforeach
    </tr>
@endforeach
<tr><th>Overall index</th>
    @foreach($selected as $u)
        @php
            $value = ($rankings->get($u->id)['audit'] ?? null)?->overall_score;
        @endphp
        <td><strong>{{ $value===null?'—':number_format($value,2) }}</strong><div>@include('partials.stars',['score'=>$value])</div></td>
    @endforeach
</tr>
</tbody></table></div></div>
@else
<div class="card p-5 text-center text-secondary">Choose universities above to compare their audit scores.</div>
@endif
@endsection
@push('scripts')
<script>
(function () {
    const form = document.getElementById('university-comparison-form');
    const picker = document.getElementById('university-choices');
    const summary = document.getElementById('compare-selected');
    const count = document.getElementById('compare-picker-count');
    const label = document.getElementById('compare-picker-label');
    const error = document.getElementById('compare-selection-error');
    const choices = [...form.querySelectorAll('input[name="universities[]"]')];
    function syncChoices() {
        const selected = choices.filter(x => x.checked);
        const n = selected.length;
        choices.forEach(x => x.disabled = n >= 4 && !x.checked);
        count.textContent = n + '/4 selected';
        label.textContent = n ? 'Change universities' : 'Choose universities';
        summary.replaceChildren();
        if (n) {
            selected.forEach(x => {
                const chip = document.createElement('span');
                chip.className = 'badge';
                chip.textContent = x.dataset.acronym;
                summary.append(chip);
            });
        } else {
            const empty = document.createElement('span');
            empty.className = 'text-secondary small';
            empty.textContent = 'No universities selected';
            summary.append(empty);
        }
        if (n >= 2) error.hidden = true;
        return n;
    }
    choices.forEach(x => x.addEventListener('change', syncChoices));
    form.addEventListener('submit', function (event) {
        if (syncChoices() < 2) {
            event.preventDefault();
            picker.open = true;
            error.hidden = false;
            picker.querySelector('summary').focus();
        } else {
            picker.open = false;
        }
    });
    syncChoices();
})();
</script>
@if($selected->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
const compared=@json($compared);
const colors=['#2563eb','#0f766e','#a16207','#7c3aed'];
if(window.Chart)new Chart(document.getElementById('compare-radar'),{type:'radar',data:{labels:['UI/UX','Mobile','Security','Performance','Content'],datasets:compared.map((c,i)=>({label:c.name,data:c.scores,borderColor:colors[i],backgroundColor:colors[i]+'30',spanGaps:false}))},options:{responsive:true,maintainAspectRatio:false,scales:{r:{min:0,max:5}}}});
</script>
@endif
@endpush
