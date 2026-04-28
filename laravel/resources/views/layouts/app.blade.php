<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Despachante SaaS')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #0f1117; color: #e2e8f0; min-height: 100vh; }

        .navbar {
            background: #1e2330; border-bottom: 1px solid #2d3748;
            padding: 0 24px; height: 56px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .navbar-brand { font-weight: 700; font-size: 1rem; color: #f8fafc; text-decoration: none; }
        .navbar-right { display: flex; align-items: center; gap: 16px; font-size: 0.85rem; }
        .saldo-badge { background: #1e3a5f; color: #60a5fa; padding: 4px 12px; border-radius: 20px; font-weight: 600; }
        .nav-link { color: #94a3b8; text-decoration: none; } .nav-link:hover { color: #e2e8f0; }
        .btn-logout { background: none; border: 1px solid #374151; color: #94a3b8; padding: 5px 14px; border-radius: 6px; cursor: pointer; font-size: 0.82rem; }
        .btn-logout:hover { border-color: #64748b; color: #e2e8f0; }

        .container { max-width: 900px; margin: 0 auto; padding: 28px 16px; }

        .alert { padding: 10px 16px; border-radius: 6px; font-size: 0.88rem; margin-bottom: 16px; }
        .alert-success { background: #0d1f17; border: 1px solid #14532d; color: #4ade80; }
        .alert-error   { background: #3b1f1f; border: 1px solid #7f1d1d; color: #fca5a5; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Despachante SaaS</a>
    <div class="navbar-right">
        @auth
            @if(!auth()->user()->isAdmin())
                <span class="saldo-badge">{{ auth()->user()->balanceFormatted() }}</span>
            @else
                <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
            @endif
            <span style="color:#475569;">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout">Sair</button>
            </form>
        @endauth
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>
