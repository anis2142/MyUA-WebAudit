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
    <link rel="stylesheet" href="{{ asset('css/sidebar-preview.css') }}">
</head>
<body class="ua-preview-shell bg-light {{ request()->routeIs('dashboard.*') ? 'ua-dashboard-page' : '' }} {{ request()->routeIs('universities.*') ? 'ua-university-page' : '' }}">
    {{-- Person 5 owns the shared layout; all others extend it. Preview navigation only. --}}
    <nav class="navbar navbar-expand-lg navbar-dark ua-sidebar" aria-label="Main navigation">
        <div class="ua-sidebar-inner">
            <a class="navbar-brand ua-brand" href="{{ route('home') }}"><span class="ua-brand-mark" aria-hidden="true">UA</span><span>MyUA-WebAudit<small>University benchmarking</small></span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNav">
                <div class="ua-nav-label">Workspace</div>
                @foreach ([
                    ['dashboard.index','dashboard.*','Dashboard','▦'],
                    ['rankings.index','rankings.*','National ranking','▤'],
                    ['universities.index','universities.*','Universities','▣'],
                    ['audits.index','audits.*','Audit management','✓'],
                    ['comparison.index','comparison.*','Comparison','⇄'],
                    ['benchmarking.index','benchmarking.*','Cluster analysis','◉'],
                ] as [$routeName, $pattern, $label, $symbol])
                    <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($routeName) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif><span class="ua-nav-icon" aria-hidden="true">{{ $symbol }}</span>{{ $label }}</a>
                @endforeach
                <div class="ua-nav-label ua-account-label">Account</div>
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><span class="ua-nav-icon" aria-hidden="true">♙</span>User management</a>
                <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}"><span class="ua-nav-icon" aria-hidden="true">↪</span>Login</a>
                <div class="ua-sidebar-footer">Malaysian public universities<br>Website audit system</div>
            </div>
        </div>
    </nav>
    <main class="container-fluid ua-workspace py-4">
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
