@php($editing=$university->exists)
<div class="ua-page-heading"><div><h1>{{ $editing?'Edit university':'Add university' }}</h1><p>Official public university directory</p></div><a class="btn btn-outline-secondary" href="{{ route('universities.index') }}">Back</a></div>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" enctype="multipart/form-data" action="{{ $editing?route('universities.update',$university):route('universities.store') }}" class="card p-4">
@csrf @if($editing) @method('PUT') @endif
<div class="row g-3">
@foreach(['name'=>'University name','acronym'=>'Acronym','location'=>'State / location','website_url'=>'Official website URL'] as $key=>$label)
<div class="col-md-6"><label for="{{ $key }}" class="form-label">{{ $label }}</label><input type="{{ $key==='website_url'?'url':'text' }}" id="{{ $key }}" name="{{ $key }}" class="form-control" value="{{ old($key,$university->{$key}) }}" maxlength="{{ $key==='acronym'?20:255 }}" required></div>
@endforeach
<div class="col-md-6"><label for="cluster" class="form-label">Cluster</label><select class="form-select" name="cluster" id="cluster" required><option value="">Select</option>@foreach(config('audit.clusters') as $cluster)<option @selected(old('cluster',$university->cluster)===$cluster)>{{ $cluster }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label" for="logo">Logo (optional)</label><input class="form-control" type="file" name="logo" id="logo" accept="image/png,image/jpeg,image/webp"><small>PNG, JPG or WebP · max 2 MB</small></div>
</div><button class="btn btn-primary align-self-start mt-4">Save university</button></form>