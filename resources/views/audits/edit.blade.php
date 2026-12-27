@extends('layouts.app')

@section('title', 'Edit Audit')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h1 class="h3">Edit Website Audit</h1>
        <p class="text-secondary">
            Update the university website audit information and scores.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('audits.update', $audit) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Audit Information</h2>

                <div class="mb-3">
                    <label for="university_id" class="form-label">
                        University
                    </label>

                    <select name="university_id" id="university_id"
                        class="form-select @error('university_id') is-invalid @enderror"
                        required>
                        <option value="">Select University</option>

                        @foreach ($universities as $university)
                            <option value="{{ $university->id }}"
                                {{ old('university_id', $audit->university_id) == $university->id ? 'selected' : '' }}>
                                {{ $university->name }}
                                ({{ $university->acronym }})
                            </option>
                        @endforeach
                    </select>

                    @error('university_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="audit_date" class="form-label">
                        Audit Date
                    </label>

                    <input type="date" name="audit_date" id="audit_date"
                        class="form-control @error('audit_date') is-invalid @enderror"
                        value="{{ old('audit_date', $audit->audit_date) }}"
                        required>

                    @error('audit_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        @foreach ($criteria as $key => $category)
            @php
                $savedScore = $audit->scores->firstWhere('category', $key);
            @endphp

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <h2 class="h5 mb-3">
                        {{ $loop->iteration }}. {{ $category['label'] }}
                    </h2>

                    @foreach ($category['items'] as $index => $question)
                        @php
                            $scoreField = 'score_' . ($index + 1);
                            $fieldName = "scores.{$key}.{$scoreField}";
                            $savedValue = $savedScore?->{$scoreField};
                        @endphp

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                {{ $index + 1 }}. {{ $question }}
                            </label>

                            <select
                                name="scores[{{ $key }}][{{ $scoreField }}]"
                                class="form-select @error($fieldName) is-invalid @enderror"
                                required>

                                <option value="">Select Score</option>

                                @foreach (config('audit.scale') as $score => $description)
                                    <option value="{{ $score }}"
                                        {{ old($fieldName, $savedValue) == $score ? 'selected' : '' }}>
                                        {{ $score }} - {{ $description }}
                                    </option>
                                @endforeach
                            </select>

                            @error($fieldName)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach

                    @php
                        $notesField = "scores.{$key}.notes";
                    @endphp

                    <div class="mb-2">
                        <label class="form-label fw-semibold">
                            Comments / Notes
                        </label>

                        <textarea
                            name="scores[{{ $key }}][notes]"
                            class="form-control"
                            rows="3"
                            maxlength="5000"
                            placeholder="Enter observations or comments...">{{ old($notesField, $savedScore?->notes) }}</textarea>
                    </div>

                </div>
            </div>
        @endforeach

        <div class="d-flex gap-2 justify-content-end mb-4">
            <a href="{{ route('audits.show', $audit) }}"
                class="btn btn-outline-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Update Audit
            </button>
        </div>

    </form>
</div>
@endsection
