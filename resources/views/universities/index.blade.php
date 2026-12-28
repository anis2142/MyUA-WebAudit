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
    .pilihan { outline: 4px solid #f59e0b; }
    #grid.senarai > .item { width: 100%; }
    .bintang { border: 0; background: none; font-size: 1.6rem; line-height: 1; color: #536982; }
    .lompat { outline: 4px solid #f59e0b; transform: scale(1.05); }
    .tirai { position: fixed; inset: 0; background: rgba(15, 23, 42, .65); z-index: 2000; display: flex; align-items: center; justify-content: center; padding: 16px; }
    .tirai[hidden] { display: none; }
    .pemenang { background: #fff; border-radius: 20px; max-width: 420px; width: 100%; animation: pop .4s ease; }
    @keyframes pop { from { opacity: 0; transform: scale(.6); } to { opacity: 1; transform: scale(1); } }
    @keyframes muncul { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    @media (prefers-reduced-motion: reduce) { .uni-card { animation: none; } }
</style>
@endpush

@section('content')
<div class="hero p-4 p-md-5 mb-4">
    <h1 class="h2">University Directory</h1>
    <p class="mb-0">Explore Malaysia's public universities and their website performance.</p>
    @if(auth()->user()?->role==='admin')<a class="btn btn-primary mt-3" href="{{ route('universities.create') }}">+ Add university</a>@endif
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<form method="GET" class="ua-filter card p-3 mb-4">@include('partials.period-fields')<button class="btn btn-primary">Apply session</button></form>
<div class="row g-3 mb-4">
    @foreach ([
        ['key'=>'all', 'count'=>$universities->count(), 'label'=>'All universities'],
        ['key'=>'evaluated', 'count'=>$ratings->count(), 'label'=>auth()->guest() ? 'Published results' : 'Evaluated'],
        ['key'=>'pending', 'count'=>max(0,$universities->count()-$ratings->count()), 'label'=>auth()->guest() ? 'No result yet' : 'Not audited yet'],
    ] as $stat)
        <div class="col-12 col-sm-4">
            <button type="button" class="card shadow-sm stat {{ $stat['key']==='all'?'active':'' }} p-3" data-status="{{ $stat['key'] }}" aria-pressed="{{ $stat['key']==='all'?'true':'false' }}">
                <span class="number" data-count="{{ $stat['count'] }}">{{ $stat['count'] }}</span>
                <span>{{ $stat['label'] }}</span>
            </button>
        </div>
    @endforeach
</div>

<div class="d-flex flex-wrap gap-2 mb-3">
    <input type="search" id="cari" class="form-control flex-grow-1 w-auto" placeholder="Type a name, acronym or location..." aria-label="Search universities">
    <button type="button" id="rawak" class="btn btn-primary">🎰 Spin &amp; Pick</button>
    <button type="button" id="kegemaran" class="btn btn-outline-warning">♡ My Favourites (<span id="bil">0</span>)</button>
    <button type="button" id="tukar" class="btn btn-outline-secondary">List View</button>
</div>

<p>Showing <strong id="jumlah">{{ $universities->count() }}</strong> universities</p>

<div class="row g-3" id="grid">
    @foreach ($universities as $university)
        <div class="col-sm-6 col-lg-4 item" data-status="{{ $ratings->has($university->id) ? 'evaluated' : 'pending' }}" data-id="{{ $university->id }}"
             data-acronym="{{ $university->acronym }}" data-name="{{ $university->name }}"
             data-url="{{ route('universities.show', ['university'=>$university->id]+$period->params()) }}"
             data-text="{{ Str::lower($university->name.' '.$university->acronym.' '.$university->location) }}">
            <div class="card uni-card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2">
                            @if($university->logo)<img class="ua-university-logo" src="{{ asset('storage/'.$university->logo) }}" alt="{{ $university->acronym }} logo">@endif
                            <h2 class="h4 mb-1">{{ $university->acronym }}</h2>
                        </div>
                        <button type="button" class="bintang" aria-label="Favourite {{ $university->acronym }}" aria-pressed="false">☆</button>
                    </div>
                    @php($result=$ratings->get($university->id))
                    <div class="mb-2">@include('partials.stars',['score'=>$result['audit']->overall_score??null]) @if($result)<strong>{{ number_format($result['audit']->overall_score,2) }}/5</strong>@endif</div>
                    <p class="mb-1">{{ $university->name }}</p>
                    <p class="text-secondary">📍 {{ $university->location }}</p>
                    <a href="{{ route('universities.show', ['university'=>$university->id]+$period->params()) }}" class="btn btn-sm btn-primary">Details</a>
                    <a href="{{ $university->website_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">Website</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<p id="kosong" class="alert alert-warning d-none">No universities found.</p>

<div id="tirai" class="tirai" hidden>
    <div class="pemenang shadow-lg p-4 text-center" role="dialog" aria-modal="true" aria-labelledby="menang-singkatan">
        <p style="font-size: 3rem" class="mb-0">🎉</p>
        <p class="text-secondary mb-1">Today's pick</p>
        <h2 id="menang-singkatan" class="display-6 fw-bold"></h2>
        <p id="menang-nama" class="lead"></p>
        <a id="menang-link" href="#" class="btn btn-primary">View Details</a>
        <button type="button" id="tutup" class="btn btn-outline-secondary">Close</button>
    </div>
</div>
@endsection

@push('scripts')
<script>


    const cari = document.getElementById('cari');
    const grid = document.getElementById('grid');
    const items = [...document.querySelectorAll('.item')];
    const stats = [...document.querySelectorAll('.stat')];
    let statusFilter = 'all';
    let favSahaja = false;
    let berpusing = false;

    // Favourites are saved in this browser only.
    let fav = [];
    try { fav = JSON.parse(localStorage.getItem('favUni')) || []; } catch (e) {}

    function lukisBintang() {
        items.forEach(item => {
            const ada = fav.includes(item.dataset.id);
            const bintang = item.querySelector('.bintang');
            bintang.textContent = ada ? '♥' : '♡';
            bintang.setAttribute('aria-pressed', ada);
        });
        document.getElementById('bil').textContent = fav.length;
    }

    function tapis() {
        const teks = cari.value.trim().toLowerCase();
        let jumlah = 0;

        items.forEach(item => {
            const padan = item.dataset.text.includes(teks) && (statusFilter === 'all' || item.dataset.status === statusFilter)
                && (!favSahaja || fav.includes(item.dataset.id));
            item.classList.toggle('d-none', !padan);
            item.querySelector('.card').classList.remove('pilihan');
            if (padan) jumlah++;
        });

        document.getElementById('jumlah').textContent = jumlah;
        document.getElementById('kosong').classList.toggle('d-none', jumlah > 0);
    }

    cari.addEventListener('input', tapis);

    stats.forEach(butang => butang.addEventListener('click', () => {
        statusFilter = butang.dataset.status;
        stats.forEach(s => {
            s.classList.toggle('active', s === butang);
            s.setAttribute('aria-pressed', String(s === butang));
        });
        tapis();
    }));

    items.forEach(item => item.querySelector('.bintang').addEventListener('click', () => {
        const id = item.dataset.id;
        fav = fav.includes(id) ? fav.filter(x => x !== id) : [...fav, id];
        try { localStorage.setItem('favUni', JSON.stringify(fav)); } catch (e) {}
        lukisBintang();
        if (favSahaja) tapis();
    }));

    document.getElementById('kegemaran').addEventListener('click', event => {
        favSahaja = !favSahaja;
        event.currentTarget.classList.toggle('active', favSahaja);
        tapis();
    });

    // Spin: the highlight jumps between cards, slows down, then shows the winner.
    document.getElementById('rawak').addEventListener('click', () => {
        const nampak = items.filter(item => !item.classList.contains('d-none'));
        if (!nampak.length || berpusing) return;
        berpusing = true;
        items.forEach(item => item.querySelector('.card').classList.remove('pilihan', 'lompat'));

        let langkah = 0;
        let semasa = null;
        const jumlahLangkah = 18;

        function pusing() {
            if (semasa) semasa.classList.remove('lompat');
            const item = nampak[Math.floor(Math.random() * nampak.length)];
            semasa = item.querySelector('.card');
            semasa.classList.add('lompat');
            item.scrollIntoView({ block: 'nearest' });

            if (++langkah < jumlahLangkah) {
                setTimeout(pusing, 60 + langkah * langkah);
                return;
            }

            semasa.classList.replace('lompat', 'pilihan');
            setTimeout(() => {
                document.getElementById('menang-singkatan').textContent = item.dataset.acronym;
                document.getElementById('menang-nama').textContent = item.dataset.name;
                document.getElementById('menang-link').href = item.dataset.url;
                document.getElementById('tirai').hidden = false;
                berpusing = false;
            }, 600);
        }

        pusing();
    });

    const tutup = () => document.getElementById('tirai').hidden = true;
    document.getElementById('tutup').addEventListener('click', tutup);
    document.getElementById('tirai').addEventListener('click', e => { if (e.target.id === 'tirai') tutup(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') tutup(); });

    lukisBintang();
    cari.value = new URLSearchParams(location.search).get('search') || '';
    tapis();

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
@push('scripts')
<script src="{{ asset('js/uni-lang.js') }}"></script>
@endpush