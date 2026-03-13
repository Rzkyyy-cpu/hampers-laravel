<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('app.name') }} — @yield('title', 'Toko Hampers')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --emerald: #10b981; --emerald-dark: #059669;
            --emerald-pale: #ecfdf5; --gold: #d97706;
            --gold-pale: #fffbeb; --text: #1e293b; --text-muted: #64748b;
            --border-emerald: rgba(16,185,129,0.25);
        }
        body { font-family: 'Lato', sans-serif; background: #f9fafb; color: var(--text); }
        .font-cinzel { font-family: 'Cinzel', serif; }
        .navbar { background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border-emerald); }
        .btn-emerald { background: linear-gradient(135deg, #059669, #10b981); color: white; border-radius: 8px; padding: 10px 20px; font-weight: 700; transition: all 0.3s; display: inline-block; }
        .btn-emerald:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(16,185,129,0.4); }
        .btn-gold { background: linear-gradient(135deg, #b45309, #d97706); color: white; border-radius: 8px; padding: 10px 20px; font-weight: 700; transition: all 0.3s; display: inline-block; }
        .btn-ghost { border: 1px solid var(--border-emerald); border-radius: 8px; padding: 8px 18px; color: var(--text-muted); transition: all 0.2s; display: inline-block; }
        .btn-ghost:hover { background: var(--emerald-pale); color: var(--emerald-dark); }
        .card { background: white; border: 1px solid var(--border-emerald); border-radius: 16px; overflow: hidden; transition: all 0.3s; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(16,185,129,0.12); }
        .input-field { background: white; border: 1px solid #d1fae5; border-radius: 8px; color: var(--text); font-family: 'Lato', sans-serif; font-size: 0.9rem; padding: 10px 14px; width: 100%; outline: none; transition: all 0.2s; }
        .input-field:focus { border-color: var(--emerald); background: var(--emerald-pale); box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
        .input-label { font-size: 0.75rem; letter-spacing: 0.08em; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 6px; }
        .badge-admin { background: #fffbeb; border: 1px solid rgba(217,119,6,0.3); color: #b45309; border-radius: 4px; font-size: 0.65rem; padding: 2px 8px; font-weight: 700; }
        .stat-card { background: white; border: 1px solid var(--border-emerald); border-radius: 12px; padding: 20px; text-align: center; }
        .alert-success { background: var(--emerald-pale); border: 1px solid var(--border-emerald); color: var(--emerald-dark); border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
        .hero-section { background: linear-gradient(135deg, #ecfdf5 0%, #fffbeb 100%); }
    </style>
</head>
<body class="min-h-screen">

    {{-- NAVBAR --}}
    <nav class="navbar sticky top-0 z-50 px-6 py-4 flex items-center justify-between">
        <a href="{{ route('catalog') }}" class="flex items-center gap-3">
            <span class="text-2xl">☽</span>
            <span class="font-cinzel text-xl font-bold tracking-widest" style="color: var(--gold)">
                HAMPERS<span style="color: var(--emerald-dark)">.</span>ID
            </span>
        </a>

        <div class="hidden md:flex items-center gap-6 text-sm">
            <a href="{{ route('catalog') }}" class="hover:text-emerald-600 transition-colors" style="color: var(--text-muted)">Katalog</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('hampers.index') }}" class="hover:text-emerald-600 transition-colors" style="color: var(--text-muted)">Dashboard Admin</a>
                @endif
            @endauth
        </div>

        <div class="flex items-center gap-3">
            @guest
                <a href="{{ route('login') }}" class="btn-ghost text-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn-gold text-sm">Daftar</a>
            @else
                <span class="text-sm font-semibold" style="color: var(--emerald-dark)">
                    {{ auth()->user()->name }}
                </span>
                @if(auth()->user()->isAdmin())
                    <span class="badge-admin">Admin</span>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="btn-ghost text-sm">Keluar</button>
                </form>
            @endguest
        </div>
    </nav>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-6 pt-4">
            <div class="alert-success">✓ {{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-6 pt-4">
            <div class="alert-error">✗ {{ session('error') }}</div>
        </div>
    @endif

    {{-- CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="px-6 py-8 text-center text-xs" style="border-top: 1px solid var(--border-emerald); color: var(--text-muted)">
        <p class="font-cinzel tracking-widest text-sm mb-2" style="color: var(--gold)">HAMPERS.ID</p>
        <p>© 2025 E-Commerce Hampers Ramadan. Semua hak dilindungi.</p>
    </footer>

</body>
</html>