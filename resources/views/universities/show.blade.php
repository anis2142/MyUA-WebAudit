@extends('layouts.app')

@section('title', $university->name)

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3">{{ $university->name }}</h1>
        <p class="text-secondary">{{ $university->acronym }}</p>

        <table class="table">
            <tr>
                <th style="width: 200px">Cluster</th>
                <td>{{ $university->cluster }}</td>
            </tr>
            <tr>
                <th>Lokasi</th>
                <td>{{ $university->location }}</td>
            </tr>
            <tr>
                <th>Website</th>
                <td><a href="{{ $university->website_url }}" target="_blank" rel="noopener">{{ $university->website_url }}</a></td>
            </tr>
        </table>

        <a href="{{ route('universities.index') }}" class="btn btn-outline-secondary">Kembali ke senarai</a>
    </div>
</div>
@endsection