@extends('layouts.app')

@section('title', 'University Directory')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3">University Directory</h1>
        <p class="text-secondary">Senarai universiti awam Malaysia.</p>

        <form method="GET" action="{{ route('universities.index') }}" class="row g-2 mb-3">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama atau singkatan">
            </div>
            <div class="col-md-3">
                <select name="cluster" class="form-select">
                    <option value="">Semua cluster</option>
                    @foreach ($clusters as $item)
                        <option value="{{ $item }}" @selected($cluster === $item)>{{ $item }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('universities.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <p>Jumlah: {{ $universities->count() }} universiti</p>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Singkatan</th>
                        <th>Nama</th>
                        <th>Cluster</th>
                        <th>Lokasi</th>
                        <th>Website</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($universities as $university)
                        <tr>
                            <td>{{ $university->acronym }}</td>
                            <td><a href="{{ route('universities.show', $university->id) }}">{{ $university->name }}</a></td>
                            <td>{{ $university->cluster }}</td>
                            <td>{{ $university->location }}</td>
                            <td><a href="{{ $university->website_url }}" target="_blank" rel="noopener">Lawati</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tiada universiti dijumpai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection