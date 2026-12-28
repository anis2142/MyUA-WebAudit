@extends('layouts.app')

@section('title', $university->name)

@push('styles')
<style>
    .hero { background: linear-gradient(135deg, #1e3a5f, #2f6db5); color: #fff; border-radius: 16px; }
    .hero h1 { color: #fff; }
    .bulatan { width: 96px; height: 96px; border-radius: 50%; background: #fff; color: #1e3a5f; font-weight: 700; }
    .info { transition: .2s; }
    .info:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(30, 58, 95, .18) !important; }
    .peta { width: 100%; height: 320px; border: 0; border-radius: 12px; }
</style>
@endpush

@section('content')
@php
    $sinopsis = [
        'UM' => "Malaysia's oldest university, offering a wide range of programmes and known for its research.",
        'UKM' => "A research university that champions Malay as a language of knowledge.",
        'USM' => "A research university in Penang, strong in science and sustainability.",
        'UPM' => "Rooted in agricultural education, now a research university with diverse fields.",
        'UTM' => "A research university known for engineering and technology.",
        'UiTM' => "A university with many campuses nationwide, providing education opportunities for Bumiputera.",
        'UIAM' => "A university that integrates knowledge with Islamic values, with students from many countries.",
        'UMS' => "A public university in Sabah, contributing to state development and Borneo environmental studies.",
        'UNIMAS' => "A public university in Sarawak, contributing to research and the local community.",
        'UUM' => "Known for management, business and social sciences.",
        'UPSI' => "Focuses on education and trains future teachers.",
        'UTHM' => "Focuses on engineering, technology and technical education.",
        'UTeM' => "A technical university that emphasises practical learning and industry links.",
        'UMPSA' => "Focuses on engineering and technology.",
        'UniMAP' => "A university in Perlis focusing on engineering and technology.",
        'UMT' => "Known for marine, maritime and aquatic resource sciences.",
        'UniSZA' => "A university in Terengganu offering fields such as Islamic studies, health and science.",
        'UMK' => "A university in Kelantan that emphasises entrepreneurship.",
        'USIM' => "Integrates revealed knowledge (naqli) and rational knowledge (aqli) in its studies.",
        'UPNM' => "Focuses on defence studies and produces military officers.",
    ];
@endphp
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="hero p-4 p-md-5 mb-4 d-flex flex-wrap align-items-center gap-4">
    <div class="bulatan d-flex align-items-center justify-content-center">@if($university->logo)<img class="ua-university-logo" src="{{ asset('storage/'.$university->logo) }}" alt="{{ $university->acronym }} logo">@else{{ $university->acronym }}@endif</div>
    <div class="flex-grow-1">
        <h1 class="h2 mb-2">{{ $university->name }}</h1>
        <span class="badge text-bg-light">{{ $university->cluster }}</span>
        <span class="ms-2">📍 {{ $university->location }}</span>
    </div>
    <a href="{{ $university->website_url }}" target="_blank" rel="noopener" class="btn btn-light">🌐 Visit Website</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card info shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h5">📖 About the University</h2>
                @isset($sinopsis[$university->acronym])
                    <p class="lead">{{ $sinopsis[$university->acronym] }}</p>
                @endisset

                <h2 class="h5 mt-4">✅ Website Audit Criteria</h2>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach (['UI/UX', 'Mobile', 'Security', 'Performance', 'Content'] as $kriteria)
                        <span class="badge rounded-pill text-bg-secondary p-2">{{ $kriteria }}</span>
                    @endforeach
                </div>

                <p class="mb-0">{{ $period->label() }}</p>
                <p>@include('partials.stars',['score'=>$rating['audit']->overall_score??null]) @if($rating)<strong>{{ number_format($rating['audit']->overall_score,2) }}/5 · {{ $rating['audit']->performance_tier }}</strong>@endif</p>
                @auth<a class="btn btn-primary" href="{{ route('audits.create',['university_id'=>$university->id]) }}">Audit this university</a>@endauth
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card info shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h5">🗺️ Location Map</h2>
                <iframe id="peta" class="peta" hidden title="Map of {{ $university->name }}"
                        data-src="https://www.google.com/maps?q={{ urlencode($university->name.', '.$university->location) }}&output=embed"></iframe>
                <div id="tiada-internet" style="padding: 80px 16px; text-align: center; background: #e3ecf7; border-radius: 12px;">
                    <p style="font-size: 2rem; margin: 0;">📍</p>
                    <strong>{{ $university->location }}</strong>
                    <p style="margin: 0;">The map needs an internet connection.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<form method="GET" class="ua-filter card p-3 mb-3">@include('partials.period-fields')<button class="btn btn-primary">Apply session</button></form>
@if($rating)
<div class="card p-3 mb-4"><h2 class="h5">Audit performance by criterion</h2><div class="table-responsive"><table class="table"><thead><tr><th>Criterion</th><th>Score / 5</th></tr></thead><tbody>@foreach(config('audit.criteria') as $key=>$criterion)<tr><td>{{ $criterion['label'] }}</td><td>{{ number_format($rating['audit']->scores->firstWhere('category',$key)->average_score,2) }}</td></tr>@endforeach</tbody></table></div><p class="mb-0">National rank: #{{ $rating['national_rank'] }} · Cluster rank: #{{ $rating['cluster_rank'] }}</p></div>
@endif
@if(auth()->user()?->role==='admin')
<div class="d-flex gap-2 mb-3"><a href="{{ route('universities.edit',$university) }}" class="btn btn-outline-primary">Edit university</a><form method="POST" action="{{ route('universities.destroy',$university) }}" onsubmit="return confirm('Delete this university?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Delete</button></form></div>
@endif
@php
    $sebelum = \App\Models\University::where('name', '<', $university->name)->orderByDesc('name')->first();
    $selepas = \App\Models\University::where('name', '>', $university->name)->orderBy('name')->first();
@endphp

<div class="d-flex flex-wrap justify-content-between gap-2">
    <div>
        @if ($sebelum)
            <a href="{{ route('universities.show', $sebelum->id) }}" class="btn btn-outline-secondary">← {{ $sebelum->acronym }}</a>
        @endif
    </div>
    <a href="{{ route('universities.index') }}" class="btn btn-primary">Back to list</a>
    <div>
        @if ($selepas)
            <a href="{{ route('universities.show', $selepas->id) }}" class="btn btn-outline-secondary">{{ $selepas->acronym }} →</a>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function semakPeta() {
        const peta = document.getElementById('peta');
        if (navigator.onLine && !peta.src) peta.src = peta.dataset.src;
        peta.hidden = !navigator.onLine;
        document.getElementById('tiada-internet').hidden = navigator.onLine;
    }

    window.addEventListener('online', semakPeta);
    window.addEventListener('offline', semakPeta);
    semakPeta();
</script>
@endpush
@push('styles')
<style>
    .hero { background-size: 200% 200% !important; background-image: linear-gradient(135deg, #1e3a5f, #2f6db5, #0f766e) !important; animation: aurora 8s ease infinite; }
    .bulatan { animation: apung 3s ease-in-out infinite; box-shadow: 0 0 0 8px rgba(255, 255, 255, .25); }
    .info { animation: naik .6s ease both; }
    .badge.rounded-pill { cursor: pointer; border: 0; transition: .2s; }
    .badge.rounded-pill:hover, .badge.rounded-pill.dipilih { background: #1e3a5f !important; transform: scale(1.12); }
    @keyframes aurora { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
    @keyframes apung { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
    @keyframes naik { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: none; } }
    @media (prefers-reduced-motion: reduce) { .hero, .bulatan, .info { animation: none; } }
</style>
@endpush

@push('scripts')
<script>
    // Favourite button (shares the same list as the directory page).
    const idUni = location.pathname.split('/').pop();
    let kegemaran = [];
    try { kegemaran = JSON.parse(localStorage.getItem('favUni')) || []; } catch (e) {}

    const butangFav = document.createElement('button');
    butangFav.type = 'button';
    butangFav.className = 'btn btn-warning';
    const tulisFav = () => butangFav.textContent = kegemaran.includes(idUni) ? '♥ Favourited' : '♡ Add to Favourites';
    butangFav.addEventListener('click', () => {
        kegemaran = kegemaran.includes(idUni) ? kegemaran.filter(x => x !== idUni) : [...kegemaran, idUni];
        try { localStorage.setItem('favUni', JSON.stringify(kegemaran)); } catch (e) {}
        tulisFav();
    });
    tulisFav();
    document.querySelector('.hero').appendChild(butangFav);

    // Click a criterion to see what it means.
    const maksud = {
        'UI/UX': 'Is the website attractive and easy to use?',
        'Mobile': 'Does it display well on a phone?',
        'Security': 'Is the connection safe, for example using HTTPS?',
        'Performance': 'Do the pages load quickly?',
        'Content': 'Is the information complete and up to date?'
    };
    const kotak = document.createElement('p');
    kotak.className = 'alert alert-primary';
    kotak.textContent = '👆 Click a criterion to learn more.';
    const pil = [...document.querySelectorAll('.badge.rounded-pill')];
    pil[0].parentElement.after(kotak);
    pil.forEach(p => p.addEventListener('click', () => {
        pil.forEach(x => x.classList.toggle('dipilih', x === p));
        kotak.textContent = maksud[p.textContent.trim()];
    }));
</script>
@endpush
@push('scripts')
<script src="{{ asset('js/uni-lang.js') }}"></script>
@endpush