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
.ua-compare-available-label { display:inline-flex; align-items:center; font-size:.75rem; color:#146c43; background:#e9f6ed; padding:3px 8px; border-radius:6px; margin-left:auto; }
.ua-compare-unavailable-list { display:grid; grid-template-columns:repeat(auto-fit,minmax(110px,1fr)); gap:6px; }
.ua-compare-unavailable-list > span { background:#f4f6f8; color:#566575; border:1px solid #e1e6eb; border-radius:6px; padding:6px 8px; font-size:.85rem; }
.ua-compare-unavailable summary { cursor:pointer; font-weight:500; color:#566575; }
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
<div class="card p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('comparison.index') }}" id="compare-period-form" class="mb-3">
        <div class="ua-filter mb-2">@include('partials.period-fields')</div>
        <button type="submit" class="btn btn-outline-primary btn-sm">Apply session</button>
    </form>
    <form method="GET" action="{{ route('comparison.index') }}" id="university-comparison-form">
    <input type="hidden" name="year" value="{{ $period->year }}">
    <input type="hidden" name="session" value="{{ $period->session }}">
    @if($selectionMessage)
        <div class="alert alert-warning" role="alert">{{ $selectionMessage }}</div>
    @endif
    <p class="small text-secondary mb-2"><strong>{{ $available->count() }} / {{ $universities->count() }}</strong> {{ $public ? 'universities with published results' : 'universities audited' }} in this session.</p>
    @if($available->count() < 2)
        <p class="alert alert-info py-2 small">At least two universities with {{ $public ? 'published results' : 'completed audits' }} are needed for comparison.</p>
    @endif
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
                        @forelse($available as $university)
                            <div class="col-6 col-md-4 col-xl-3">
                                <label class="ua-compare-choice">
                                    <input type="checkbox" name="universities[]" value="{{ $university->id }}" data-acronym="{{ $university->acronym }}" @checked($selected->contains('id',$university->id))>
                                    <strong>{{ $university->acronym }}</strong>
                                    <span class="ua-compare-available-label">{{ $public ? 'Published' : 'Audited' }}</span>
                                    <small class="text-secondary">{{ $university->name }}</small>
                                </label>
                            </div>
                        @empty
                            <div class="col-12 text-secondary small py-3">No eligible universities in this session.</div>
                        @endforelse
                    </div>
                </div>
                @if($unavailable->isNotEmpty())
                    <details class="ua-compare-unavailable mt-3">
                        <summary>{{ $public ? 'No published result' : 'Not audited' }} ({{ $unavailable->count() }})</summary>
                        <div class="ua-compare-unavailable-list mt-2">
                            @foreach($unavailable as $university)
                                <span title="{{ $university->name }}">{{ $university->acronym }}</span>
                            @endforeach
                        </div>
                    </details>
                @endif
            </div>
        </details>
        <p class="text-danger small mt-2 mb-0" id="compare-selection-error" role="alert" hidden>Select at least two universities.</p>
    </fieldset>
    @if($errors->any())<div class="alert alert-danger mt-3">{{ $errors->first() }}</div>@endif
    <p id="compare-period-notice" class="small text-secondary mt-2 mb-0" hidden>Apply the new session before selecting universities.</p>
    <button type="submit" id="compare-submit" class="btn btn-primary mt-3" @disabled($available->count() < 2)>Compare universities</button>
    </form>
</div>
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
    const periodForm = document.getElementById('compare-period-form');
    const year = periodForm.querySelector('[name="year"]');
    const session = periodForm.querySelector('[name="session"]');
    const compareButton = document.getElementById('compare-submit');
    const notice = document.getElementById('compare-period-notice');
    const picker = document.getElementById('university-choices');
    const summary = document.getElementById('compare-selected');
    const count = document.getElementById('compare-picker-count');
    const label = document.getElementById('compare-picker-label');
    const error = document.getElementById('compare-selection-error');
    const choices = [...form.querySelectorAll('input[name="universities[]"]')];
    function periodChanged() {
        return year.value !== form.querySelector('[name="year"]').value || session.value !== form.querySelector('[name="session"]').value;
    }
    function syncChoices() {
        const selected = choices.filter(x => x.checked);
        const n = selected.length;
        const dirty = periodChanged();
        choices.forEach(x => x.disabled = dirty || (n >= 4 && !x.checked));
        compareButton.disabled = dirty || choices.length < 2;
        notice.hidden = !dirty;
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
    year.addEventListener('input', syncChoices);
    session.addEventListener('change', syncChoices);
    form.addEventListener('submit', function (event) {
        if (periodChanged()) {
            event.preventDefault();
            syncChoices();
            return;
        }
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
