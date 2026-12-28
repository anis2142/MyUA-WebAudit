@php($editing = isset($audit))
<div class="ua-page-heading"><div><h1>{{ $editing ? 'Edit Website Audit' : 'New Website Audit' }}</h1><p>Evaluate the official website across 15 questions.</p></div><a class="btn btn-outline-secondary" href="{{ route('audits.index') }}">Back</a></div>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ $editing ? route('audits.update',$audit) : route('audits.store') }}" id="audit-survey">
@csrf
@if($editing) @method('PUT') @endif
<div class="card p-4 mb-4">
<h2 class="h5">Audit information</h2>
<div class="row g-3"><div class="col-lg-7"><label for="university_id" class="form-label">University</label><select id="university_id" name="university_id" class="form-select" required>
<option value="">Select university</option>@foreach($universities as $university)<option value="{{ $university->id }}" @selected(old('university_id',$audit->university_id??request('university_id'))==$university->id)>{{ $university->acronym }} — {{ $university->name }}</option>@endforeach
</select></div><div class="col-lg-3"><label class="form-label" for="audit_date">Audit date</label><input type="date" class="form-control" id="audit_date" name="audit_date" min="2000-01-01" max="2100-12-31" value="{{ old('audit_date',isset($audit)?$audit->audit_date->format('Y-m-d'):now('Asia/Kuala_Lumpur')->toDateString()) }}" required></div><div class="col-lg-2"><label class="form-label">Audit session</label><div id="audit-session-label" class="fw-semibold py-2">—</div></div></div>
</div>
<div class="card p-3 mb-4 ua-survey-progress"><div class="d-flex justify-content-between align-items-center"><strong>Audit progress</strong><span id="answered-count">0 / 15 answered</span></div><div class="progress mt-2" role="progressbar" aria-label="Questions answered" aria-valuemin="0" aria-valuemax="15" aria-valuenow="0"><div id="survey-progress" class="progress-bar" style="width:0%"></div></div></div>
@foreach($criteria as $key=>$category)
@php($previous = isset($audit)?$audit->scores->firstWhere('category',$key):null)
<section class="card p-3 p-md-4 mb-4 ua-survey-category" data-category="{{ $key }}">
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3"><h2 class="h5 mb-0">{{ $loop->iteration }}. {{ $category['label'] }}</h2><span class="ua-category-average text-secondary">— / 5</span></div>
@if($key==='security')<div class="d-flex flex-wrap align-items-center gap-2 mb-3"><button type="button" class="btn btn-sm btn-outline-primary" id="check-https" data-url="{{ route('audits.https', ['university'=>123456789]) }}">Check HTTPS</button><span id="https-result" role="status" class="small text-secondary">Optional: verify TLS and suggest a score.</span></div>@endif
<p class="small text-secondary">1 Very Poor · 2 Poor · 3 Average · 4 Good · 5 Excellent</p>
<div class="ua-survey-table">
    <div class="ua-survey-row ua-survey-head"><div>Evaluation item</div>@foreach(config('audit.scale') as $score=>$description)<div><strong>{{ $score }}</strong><small>{{ $description }}</small></div>@endforeach</div>
    @foreach($category['items'] as $index=>$question)
    @php($scoreField='score_'.($index+1))
    @php($fieldName='scores.'.$key.'.'.$scoreField)
    <div class="ua-survey-row" role="group" aria-labelledby="q-{{ $key }}-{{ $index }}"><div class="ua-question" id="q-{{ $key }}-{{ $index }}">{{ $index+1 }}. {{ $question }}</div>
        @foreach(config('audit.scale') as $score=>$description)
        <label class="ua-score-choice" title="{{ $description }}"><input type="radio" name="scores[{{ $key }}][{{ $scoreField }}]" value="{{ $score }}" aria-label="{{ $question }}: {{ $score }} {{ $description }}" required @checked(old($fieldName,$previous?->{$scoreField})==$score)><span>{{ $score }}</span></label>
        @endforeach
    </div>
    @error($fieldName)<p class="text-danger small">{{ $message }}</p>@enderror
    @endforeach
</div>
<label class="form-label mt-3" for="notes-{{ $key }}">Auditor remarks (optional)</label><textarea class="form-control" id="notes-{{ $key }}" name="scores[{{ $key }}][notes]" rows="2" maxlength="5000">{{ old('scores.'.$key.'.notes',$previous?->notes) }}</textarea>
</section>
@endforeach
<div class="card p-3 d-flex flex-row flex-wrap justify-content-between align-items-center gap-3"><div><span class="text-secondary">Estimated overall score</span><div class="h3 mb-0" id="overall-preview">— / 5</div></div><button type="submit" class="btn btn-primary px-4">{{ $editing?'Save changes':'Submit audit' }}</button></div>
</form>