@extends('layouts.app')

@section('title', $university->exists ? 'Edit University' : 'Add University')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3 mb-3">{{ $university->exists ? 'Edit University' : 'Add University' }}</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ $university->exists ? route('universities.update', $university->id) : route('universities.store') }}">
            @csrf
            @if ($university->exists)
                @method('PUT')
            @endif

            @foreach (['acronym' => 'Acronym', 'name' => 'Name', 'location' => 'Location', 'website_url' => 'Website URL'] as $field => $label)
                <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                <input class="form-control mb-3" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $university->$field) }}" required>
            @endforeach

            <label class="form-label" for="cluster">Cluster</label>
            <select class="form-select mb-3" id="cluster" name="cluster" required>
                <option value="">-- Pilih --</option>
                @foreach ($clusters as $item)
                    <option value="{{ $item }}" @selected(old('cluster', $university->cluster) === $item)>{{ $item }}</option>
                @endforeach
            </select>

            <button class="btn btn-primary">Save</button>
            <a href="{{ route('universities.index') }}" class="btn btn-outline-secondary">Back</a>
        </form>
    </div>
</div>
@endsection