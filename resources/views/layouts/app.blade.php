<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyUA WebAudit') | MyUA WebAudit</title>
    <link rel="icon" type="image/png" sizes="128x128" href="{{ asset('images/myua-mark.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/ua-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar-preview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/application.css') }}">
</head>
<body class="ua-preview-shell bg-light {{ request()->routeIs('dashboard.*') ? 'ua-dashboard-page' : '' }} {{ request()->routeIs('universities.*') ? 'ua-university-page' : '' }}">
    {{-- Shared navigation; controllers enforce role permissions independently. --}}
    <nav class="navbar navbar-expand-lg navbar-dark ua-sidebar" aria-label="Main navigation">
        <div class="ua-sidebar-inner">
            <a class="navbar-brand ua-brand" href="{{ route('home') }}"><img class="ua-brand-mark" src="{{ asset('images/myua-mark.png') }}" alt="" width="42" height="42"><span>MyUA WebAudit<small>University benchmarking</small></span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNav">
                <div class="ua-nav-label">Workspace</div>
                @php
                $navigation = [
                    ['dashboard.index','dashboard.*','Dashboard','▦'],
                    ['results.index','results.*','Results','◉'],
                    ['universities.index','universities.*','Universities','▣'],
                    ['comparison.index','comparison.*','Comparison','⇄'],
                    ['benchmarking.index','benchmarking.*','Cluster analysis','▤'],
                ];
                if (auth()->check()) array_splice($navigation, 1, 0, [
                    ['rankings.index','rankings.*','National ranking','▤'],
                    ['audits.index','audits.*','Audit management','✓'],
                ]);
                @endphp
                @foreach ($navigation as [$routeName, $pattern, $label, $symbol])
                    <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($routeName) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif><span class="ua-nav-icon" aria-hidden="true">{{ $symbol }}</span>{{ $label }}</a>
                @endforeach
                <div class="ua-nav-label ua-account-label">Account</div>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><span class="ua-nav-icon" aria-hidden="true">♙</span>User management</a>
                    @elseif(auth()->user()->role === 'auditor' && \App\Services\LocalAdminSetup::available(request()))
                        <a class="nav-link {{ request()->routeIs('admin.setup*') ? 'active' : '' }}" href="{{ route('admin.setup') }}"><span class="ua-nav-icon" aria-hidden="true">♙</span>Set up admin</a>
                    @endif
                    <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}"><span class="ua-nav-icon" aria-hidden="true">♙</span>My profile</a>
                    <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="nav-link w-100 border-0 bg-transparent text-start"><span class="ua-nav-icon" aria-hidden="true">↪</span>Logout</button></form>
                    <div class="ua-sidebar-footer">{{ auth()->user()->name }}<br>{{ ucfirst(auth()->user()->role) }}</div>
                @else
                    <a class="nav-link" href="{{ route('login') }}"><span class="ua-nav-icon" aria-hidden="true">↪</span>Login</a>
                    <a class="nav-link" href="{{ route('register') }}"><span class="ua-nav-icon" aria-hidden="true">+</span>Register</a>
                @endauth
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
