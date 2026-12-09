<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') — SSO Yayasan Putra Harapan</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo-yayasan.jpg') }}">
    @include('partials.theme')
    <style>
        body { margin: 0; background: var(--paper); color: var(--text); font-family: var(--font-sans); }

        .rail { position: fixed; inset: 0 auto 0 0; width: 252px; z-index: 30;
            background: radial-gradient(120% 60% at 0% 0%, #12524b 0%, #0c3b37 55%, #082b27 100%);
            color: #cfe3df; display: flex; flex-direction: column; padding: 18px 14px; }
        .rail .brand { display: flex; align-items: center; gap: 11px; padding: 4px 8px 18px; text-decoration: none; color: inherit; }
        .rail .brand img { width: 40px; height: 40px; object-fit: contain; background: #fff; border-radius: 11px; padding: 3px; }
        .rail .brand strong { display: block; font-size: 13.5px; color: #fff; letter-spacing: -.01em; }
        .rail .brand span { font-size: 10px; letter-spacing: .16em; text-transform: uppercase; color: #8fb6b0; font-family: var(--font-mono); }

        .rail .grp { font-family: var(--font-mono); font-size: 10px; letter-spacing: .16em; text-transform: uppercase;
            color: #7ea9a3; padding: 14px 12px 8px; }
        .rail a.nav { display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 9px;
            color: #cfe3df; text-decoration: none; font-size: 13.5px; font-weight: 500;
            transition: background .15s var(--ease), color .15s var(--ease); }
        .rail a.nav svg { width: 17px; height: 17px; opacity: .8; }
        .rail a.nav:hover { background: rgba(255,255,255,.07); color: #fff; }
        .rail a.nav.active { background: #fff; color: var(--ink); }
        .rail a.nav.active svg { opacity: 1; color: var(--brand); }
        .rail .spacer { flex: 1; }
        .rail .rail-foot { border-top: 1px solid rgba(255,255,255,.1); padding-top: 12px; margin-top: 12px; }
        .rail .ubox { display: flex; align-items: center; gap: 10px; padding: 10px 8px; }
        .rail .ubox .av { width: 34px; height: 34px; border-radius: 50%; background: rgba(255,255,255,.14);
            display: grid; place-items: center; font-weight: 800; font-size: 12.5px; color: #fff; flex: 0 0 auto; }
        .rail .ubox .nm { line-height: 1.2; min-width: 0; }
        .rail .ubox .nm strong { display: block; font-size: 12.5px; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .rail .ubox .nm span { font-size: 10.5px; color: #8fb6b0; text-transform: capitalize; }

        .main { margin-left: 252px; min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { position: sticky; top: 0; z-index: 20; display: flex; align-items: center; gap: 14px;
            height: 64px; padding: 0 28px; background: rgba(246,244,239,.82); backdrop-filter: saturate(140%) blur(10px);
            border-bottom: 1px solid var(--line); }
        .menu-toggle { display: none; width: 38px; padding: 0; }
        .menu-toggle svg { width: 19px; height: 19px; }
        .crumb { font-size: 12.5px; color: var(--muted); }
        .crumb b { color: var(--text); font-weight: 600; }
        .topbar .right { margin-left: auto; display: flex; align-items: center; gap: 8px; }

        .page { padding: 28px; max-width: 1120px; width: 100%; }
        .page-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; }
        .page-head h1 { font-size: 23px; letter-spacing: -.02em; margin: 0 0 5px; }
        .page-head p { margin: 0; color: var(--muted); font-size: 13.5px; }

        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; }
        .stat { padding: 18px; }
        .stat .lbl { display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: var(--muted); }
        .stat .lbl svg { width: 17px; height: 17px; color: var(--brand); opacity: .8; }
        .stat .num { font-size: 30px; font-weight: 800; letter-spacing: -.03em; margin-top: 8px; line-height: 1; }
        .stat.accent .lbl svg { color: var(--accent); }

        .app-cell { display: flex; align-items: center; gap: 12px; }
        .app-logo { width: 38px; height: 38px; border-radius: 10px; object-fit: contain; background: #f4f1ea; border: 1px solid var(--line); padding: 3px; flex: 0 0 auto; }
        .app-initial { width: 38px; height: 38px; border-radius: 10px; display: grid; place-items: center; flex: 0 0 auto;
            background: var(--brand-tint); color: var(--brand-strong); font-weight: 800; border: 1px solid #cfe6e1; }
        .app-cell .meta strong { display: block; font-size: 13.5px; }
        .app-cell .meta span { font-size: 12px; color: var(--muted); }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }

        .secret { background: var(--ink); color: #d8e6e3; border-radius: var(--radius); padding: 16px 18px; margin-bottom: 20px; }
        .secret .hd { font-weight: 700; color: #fff; font-size: 13.5px; margin-bottom: 10px; display: flex; gap: 8px; align-items: center; }
        .secret .kv { display: flex; flex-wrap: wrap; gap: 8px 10px; font-size: 12.5px; margin-top: 6px; align-items: center; }
        .secret .kv b { color: #9fc3bd; font-weight: 600; }
        .secret code { background: rgba(255,255,255,.1); color: #fff; padding: 4px 9px; border-radius: 6px; font-family: var(--font-mono); word-break: break-all; }

        .form-card { padding: 24px; max-width: 640px; }
        .row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .check { display: inline-flex; align-items: center; gap: 9px; font-size: 13.5px; cursor: pointer; }
        .check input { width: 17px; height: 17px; accent-color: var(--brand); }
        .logo-preview { display: inline-flex; align-items: center; gap: 12px; margin-bottom: 10px; }
        .logo-preview img { width: 48px; height: 48px; object-fit: contain; border-radius: 10px; background: #f4f1ea; border: 1px solid var(--line); padding: 4px; }

        .dock { position: fixed; inset: 0; background: rgba(8,43,39,.45); display: none; z-index: 25; }
        .dock.show { display: block; }

        @media (max-width: 900px) {
            .rail { transform: translateX(-100%); transition: transform .2s var(--ease); }
            .rail.open { transform: none; }
            .main { margin-left: 0; }
            .menu-toggle { display: inline-flex; }
            .page { padding: 20px; }
            .row2 { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .topbar { padding: 0 16px; gap: 10px; }
            .topbar .right { display: none; }
            .crumb { min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .page-head h1 { font-size: 21px; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#page">Langsung ke konten</a>

    <aside class="rail" id="rail">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('img/logo-yayasan.jpg') }}" alt="Yayasan Putra Harapan">
            <span><strong>Panel Admin</strong><span>SSO</span></span>
        </a>

        <div class="grp">Kelola</div>
        <a class="nav {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
            Dashboard
        </a>
        <a class="nav {{ request()->routeIs('admin.apps.*') ? 'active' : '' }}" href="{{ route('admin.apps.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            Aplikasi
        </a>

        <div class="grp">Lainnya</div>
        <a class="nav" href="{{ route('home') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/></svg>
            Beranda
        </a>
        <a class="nav" href="{{ route('docs') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h11l5 5v11H4z"/><path d="M8 12h8M8 16h5"/></svg>
            Dokumentasi
        </a>

        <div class="spacer"></div>
        <div class="rail-foot">
            <div class="ubox">
                <span class="av">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="nm">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->role ?? 'admin' }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-block btn-sm" type="submit" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:#fff;">Keluar</button>
            </form>
        </div>
    </aside>
    <div class="dock" id="dock"></div>

    <div class="main">
        <div class="topbar">
            <button class="btn btn-sm menu-toggle" type="button" onclick="toggleRail()" aria-label="Buka menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <div class="crumb">Panel Admin / <b>@yield('title', 'Dashboard')</b></div>
            <div class="right">
                <a class="btn btn-sm btn-ghost" href="{{ route('home') }}">Ke Beranda</a>
            </div>
        </div>

        <main class="page" id="page">
            @if (session('status'))
                <div class="alert alert-ok" role="status" style="margin-bottom:18px;">{{ session('status') }}</div>
            @endif

            @if (session('new_client'))
                <div class="secret" role="status">
                    <div class="hd">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 4v5c0 4-3 7-7 9-4-2-7-5-7-9V7z"/></svg>
                        Simpan sekarang — secret tidak ditampilkan lagi
                    </div>
                    <div class="kv"><b>Client ID</b> <code>{{ session('new_client.id') }}</code></div>
                    <div class="kv"><b>Client Secret</b> <code>{{ session('new_client.secret') }}</code></div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-err" role="alert" style="margin-bottom:18px;">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleRail() {
            document.getElementById('rail').classList.toggle('open');
            document.getElementById('dock').classList.toggle('show');
        }
        document.getElementById('dock').addEventListener('click', toggleRail);
    </script>
</body>
</html>
