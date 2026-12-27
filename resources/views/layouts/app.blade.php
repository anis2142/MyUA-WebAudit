<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyUA-WebAudit') | MyUA-WebAudit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
    @if (request()->routeIs('dashboard.*', 'universities.*'))
        <link rel="stylesheet" href="{{ asset('css/ua-theme.css') }}">
    @endif
</head>
<body class="bg-light {{ request()->routeIs('dashboard.*') ? 'ua-dashboard-page' : '' }} {{ request()->routeIs('universities.*') ? 'ua-university-page' : '' }}">
    {{-- Person 5 owns the shared layout; all others extend it. Preview navigation only. --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">MyUA-WebAudit</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.index') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('rankings.index') }}">Ranking</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('universities.index') }}">Universities</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('audits.index') }}">Audits</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('comparison.index') }}">Compare</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('benchmarking.index') }}">Clusters</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container py-4">
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
