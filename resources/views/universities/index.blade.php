@extends('layouts.app')

@section('title', 'University Directory')

@push('styles')
<style>
    .hero { background: linear-gradient(135deg, #1e3a5f, #2f6db5); color: #fff; border-radius: 16px; }
    .hero h1 { color: #fff; }
    .stat { cursor: pointer; border: 2px solid transparent; transition: .2s; width: 100%; }
    .stat:hover { transform: translateY(-4px); }
    .stat.active { border-color: #1e3a5f; background: #e3ecf7; }
    .stat .number { font-size: 2rem; font-weight: 700; color: #1e3a5f; }
    .uni-card { transition: .25s; animation: muncul .4s ease both; }
    .uni-card:hover { transform: translateY(-6px); box-shadow: 0 12px 24px rgba(30, 58, 95, .18) !important; }
    .badge-Research { background: #1d4ed8; }
    .badge-Comprehensive { background: #0f766e; }
    .badge-Focused { background: #b45309; }
    .pilihan { outline: 4px solid #f59e0b; }
    #grid.senarai > .item { width: 100%; }
    @keyframes muncul { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    @media (prefers-reduced-motion: reduce) { .uni-card { animation: none; } }
</style>
@endpush

@section('content')
<div class="hero p-4 p-md-5 mb-4">
    <h1 class="h2">University Directory</h1>
    <p class="mb-0">Explore Malaysia's public universities. Click a cluster, type to search, or try a random pick.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <button type="button" class="card shadow-sm stat active p-3" data-cluster="">
            <span class="number" data-count="{{ $universities->count() }}">{{ $universities->count() }}</span>
            <span>All</span>
        </button>
    </div>
    @foreach ($clusters as $item)
        <div class="col-6 col-md-3">
            <button type="button" class="card shadow-sm stat p-3" data-cluster="{{ $item }}">
                <span class="number" data-count="{{ $universities->where('cluster', $item)->count() }}">{{ $universities->where('cluster', $item)->count() }}</span>
                <span>{{ $item }}</span>
            </button>
        </div>
    @endforeach
</div>

<div class="d-flex flex-wrap gap-2 mb-3">
    <input type="search" id="cari" class="form-control flex-grow-1 w-auto" placeholder="Type a name, acronym or location..." aria-label="Search universities">
    <button type="button" id="rawak" class="btn btn-primary">🎲 Random Pick</button>
    <button type="button" id="tukar" class="btn btn-outline-secondary">List View</button>
</div>

<p>Showing <strong id="jumlah">{{ $universities->count() }}</strong> universities</p>

<div class="row g-3" id="grid">
    @foreach ($universities as $university)
        <div class="col-sm-6 col-lg-4 item" data-cluster="{{ $university->cluster }}"
             data-text="{{ Str::lower($university->name.' '.$university->acronym.' '.$university->location) }}">
            <div class="card uni-card shadow-sm h-100">
                <div class="card-body">
                    <span class="badge badge-{{ $university->cluster }} mb-2">{{ $university->cluster }}</span>
                    <h2 class="h4 mb-1">{{ $university->acronym }}</h2>
                    <p class="mb-1">{{ $university->name }}</p>
                    <p class="text-secondary">📍 {{ $university->location }}</p>
                    <a href="{{ route('universities.show', $university->id) }}" class="btn btn-sm btn-primary">Details</a>
                    <a href="{{ $university->website_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">Website</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<p id="kosong" class="alert alert-warning d-none">No universities found.</p>
@endsection

@push('scripts')
<script>
    // Remove old ?search= from the address so all universities load.
    if (location.search) location.replace(location.pathname);

    const cari = document.getElementById('cari');
    const grid = document.getElementById('grid');
    const items = [...document.querySelectorAll('.item')];
    const stats = [...document.querySelectorAll('.stat')];
    let cluster = '';

    function tapis() {
        const teks = cari.value.trim().toLowerCase();
        let jumlah = 0;

        items.forEach(item => {
            const padan = item.dataset.text.includes(teks) && (cluster === '' || item.dataset.cluster === cluster);
            item.classList.toggle('d-none', !padan);
            item.querySelector('.card').classList.remove('pilihan');
            if (padan) jumlah++;
        });

        document.getElementById('jumlah').textContent = jumlah;
        document.getElementById('kosong').classList.toggle('d-none', jumlah > 0);
    }

    cari.addEventListener('input', tapis);

    stats.forEach(butang => butang.addEventListener('click', () => {
        cluster = butang.dataset.cluster;
        stats.forEach(s => s.classList.toggle('active', s === butang));
        tapis();
    }));

    document.getElementById('rawak').addEventListener('click', () => {
        const nampak = items.filter(item => !item.classList.contains('d-none'));
        if (!nampak.length) return;
        items.forEach(item => item.querySelector('.card').classList.remove('pilihan'));
        const terpilih = nampak[Math.floor(Math.random() * nampak.length)];
        terpilih.querySelector('.card').classList.add('pilihan');
        terpilih.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    document.getElementById('tukar').addEventListener('click', event => {
        const senarai = grid.classList.toggle('senarai');
        event.target.textContent = senarai ? 'Card View' : 'List View';
    });

    // Count up from 0.
    document.querySelectorAll('[data-count]').forEach(el => {
        const sasaran = Number(el.dataset.count);
        let n = 0;
        el.textContent = 0;
        const masa = setInterval(() => {
            el.textContent = Math.min(++n, sasaran);
            if (n >= sasaran) clearInterval(masa);
        }, 40);
    });
</script>
@endpush