<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda — SSO Yayasan Putra Harapan</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo-yayasan.jpg') }}">
    @include('partials.theme')
    <style>
        body { margin: 0; min-height: 100vh; background: var(--paper); color: var(--text); font-family: var(--font-sans); }
        .wrap { max-width: 1120px; margin: 0 auto; padding: 0 24px; }

        .topbar { position: sticky; top: 0; z-index: 20; background: rgba(246, 244, 239, .82); backdrop-filter: saturate(140%) blur(10px); border-bottom: 1px solid var(--line); }
        .topbar-inner { display: flex; align-items: center; gap: 14px; height: 66px; }
        .brand { display: flex; align-items: center; gap: 11px; text-decoration: none; color: inherit; }
        .brand img { width: 40px; height: 40px; object-fit: contain; background: #fff; border-radius: 11px; padding: 3px; border: 1px solid var(--line); }
        .brand .wm strong { display: block; font-size: 14px; letter-spacing: -.01em; }
        .brand .wm span { font-size: 10.5px; letter-spacing: .16em; text-transform: uppercase; color: var(--muted); font-family: var(--font-mono); }
        .top-actions { margin-left: auto; display: flex; align-items: center; gap: 8px; }

        .who { display: flex; align-items: center; gap: 10px; padding: 6px 6px 6px 14px; border: 1px solid var(--line); background: #fff; border-radius: 999px; }
        .who .txt { line-height: 1.15; text-align: right; }
        .who .txt strong { display: block; font-size: 13px; }
        .who .txt span { font-size: 11px; color: var(--muted); text-transform: capitalize; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center;
            background: var(--brand-tint); color: var(--brand-strong); font-weight: 800; font-size: 13px; border: 1px solid #cfe6e1; flex: 0 0 auto; }

        /* Mobile account menu (details/summary, no JS) */
        .account { display: none; position: relative; }
        .account > summary { list-style: none; display: flex; align-items: center; gap: 8px; padding: 5px 10px 5px 5px;
            background: #fff; border: 1px solid var(--line); border-radius: 999px; cursor: pointer; }
        .account > summary::-webkit-details-marker { display: none; }
        .account > summary .avatar { width: 32px; height: 32px; }
        .account > summary .caret { width: 15px; height: 15px; color: var(--muted); transition: transform .18s var(--ease); }
        .account[open] > summary .caret { transform: rotate(180deg); }
        .account-panel { position: absolute; right: 0; top: calc(100% + 10px); width: 244px;
            background: #fff; border: 1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow-lg);
            padding: 6px; z-index: 40; }
        .account-head { padding: 10px 12px 12px; border-bottom: 1px solid var(--line); margin-bottom: 6px; }
        .account-head strong { display: block; font-size: 13.5px; letter-spacing: -.01em; }
        .account-head span { font-size: 11.5px; color: var(--muted); text-transform: capitalize; }
        .account-panel a, .account-panel button {
            display: flex; align-items: center; gap: 10px; width: 100%;
            padding: 10px 12px; border-radius: 9px; font-size: 13.5px; font-weight: 500;
            color: var(--text); text-decoration: none; background: transparent; border: 0; cursor: pointer; text-align: left;
            transition: background .14s var(--ease); }
        .account-panel a:hover, .account-panel button:hover { background: #f4f1ea; }
        .account-panel svg { width: 17px; height: 17px; color: var(--muted); }
        .account-panel .sep { height: 1px; background: var(--line); margin: 6px 4px; }
        .account-panel form { margin: 0; }
        .account-panel .danger { color: var(--danger); }
        .account-panel .danger svg { color: var(--danger); }

        .hero { position: relative; overflow: hidden; margin-top: 26px; border-radius: var(--radius-lg);
            background: radial-gradient(120% 140% at 100% 0%, #12524b 0%, #0c3b37 60%, #082b27 100%);
            color: #eaf3f0; padding: clamp(26px, 4vw, 42px); }
        .hero .stars { position: absolute; right: -40px; top: -60px; width: 380px; height: 380px; opacity: .45; }
        .hero .inner { position: relative; max-width: 46ch; }
        .hero .eyebrow { color: #ffb98f; }
        .hero h1 { font-size: clamp(23px, 3vw, 32px); line-height: 1.14; letter-spacing: -.02em; margin: 10px 0 10px; font-weight: 800; }
        .hero p { margin: 0; color: #b9d3ce; font-size: 14.5px; line-height: 1.6; }
        .hero .meta { display: flex; flex-wrap: wrap; gap: 10px 22px; margin-top: 18px; font-size: 12.5px; color: #9fc3bd; }
        .hero .meta span { display: inline-flex; align-items: center; gap: 7px; }
        .hero .meta svg { width: 15px; height: 15px; }

        .section-head { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; margin: 36px 0 16px; }
        .section-head h2 { font-size: 18px; letter-spacing: -.01em; margin: 0; }
        .section-head .count { font-size: 12.5px; color: var(--muted); font-family: var(--font-mono); }

        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(252px, 1fr)); gap: 16px; }
        .app {
            position: relative; display: flex; align-items: flex-start; gap: 14px;
            padding: 18px; text-decoration: none; color: inherit;
            background: var(--card); border: 1px solid var(--line); border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            transition: transform .18s var(--ease), box-shadow .18s var(--ease), border-color .18s var(--ease);
        }
        .app::after { content: ""; position: absolute; left: 18px; right: 18px; bottom: 0; height: 2px;
            background: var(--accent); border-radius: 2px; transform: scaleX(0); transform-origin: left;
            transition: transform .2s var(--ease); }
        .app:hover { transform: translateY(-3px); box-shadow: var(--shadow); border-color: #d8cfc0; }
        .app:hover::after { transform: scaleX(1); }
        .tile { width: 48px; height: 48px; flex: 0 0 auto; border-radius: 12px; object-fit: contain;
            background: #f4f1ea; padding: 6px; border: 1px solid var(--line); }
        .tile-fallback { width: 48px; height: 48px; flex: 0 0 auto; border-radius: 12px; display: grid; place-items: center;
            background: var(--brand-tint); color: var(--brand-strong); font-weight: 800; font-size: 19px; border: 1px solid #cfe6e1; }
        .app .body { min-width: 0; }
        .app h3 { font-size: 15px; margin: 2px 0 5px; letter-spacing: -.01em; }
        .app p { font-size: 12.8px; color: var(--muted); line-height: 1.5; margin: 0;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .app .go { margin-top: 12px; font-size: 12.5px; font-weight: 700; color: var(--brand); display: inline-flex; gap: 6px; align-items: center; }
        .app .go svg { width: 14px; height: 14px; transition: transform .18s var(--ease); }
        .app:hover .go svg { transform: translateX(3px); }

        .empty { text-align: center; padding: 48px 24px; border: 1px dashed var(--line-strong); border-radius: var(--radius);
            background: #fffdf9; color: var(--muted); }
        .empty svg { width: 40px; height: 40px; color: #c9c1b2; margin-bottom: 10px; }

        .foot { margin: 46px 0 40px; padding-top: 22px; border-top: 1px solid var(--line);
            display: flex; flex-wrap: wrap; gap: 10px 20px; align-items: center; font-size: 12.5px; color: var(--muted); }
        .foot a { font-weight: 600; }

        @media (max-width: 720px) {
            .topbar-inner { gap: 10px; }
            .top-actions { display: none; }
            .account { display: block; margin-left: auto; }
            .brand .wm span { display: none; }
            .brand img { width: 36px; height: 36px; }
            .foot { gap: 8px 16px; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#apps">Langsung ke daftar aplikasi</a>

    <header class="topbar">
        <div class="wrap topbar-inner">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('img/logo-yayasan.jpg') }}" alt="Yayasan Putra Harapan">
                <span class="wm"><strong>Putra Harapan</strong><span>Portal SSO</span></span>
            </a>

            <div class="top-actions">
                <a class="btn btn-ghost btn-sm" href="{{ route('docs') }}">Dokumentasi</a>
                @if (in_array(auth()->user()->role, \App\Http\Middleware\EnsureUserIsAdmin::ROLES, true))
                    <a class="btn btn-sm" href="{{ route('admin.dashboard') }}">Panel Admin</a>
                @endif
                <div class="who">
                    <div class="txt">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->role ?? 'pengguna' }}</span>
                    </div>
                    <span class="avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost btn-sm" type="submit">Keluar</button>
                </form>
            </div>

            @php($isAdmin = in_array(auth()->user()->role, \App\Http\Middleware\EnsureUserIsAdmin::ROLES, true))
            <details class="account">
                <summary aria-label="Buka menu akun">
                    <span class="avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
                    <svg class="caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                </summary>
                <div class="account-panel">
                    <div class="account-head">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->role ?? 'pengguna' }}</span>
                    </div>

                    @if ($isAdmin)
                        <a href="{{ route('admin.dashboard') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                            Panel Admin
                        </a>
                    @endif
                    <a href="{{ route('docs') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h11l5 5v11H4z"/><path d="M8 12h8M8 16h5"/></svg>
                        Dokumentasi
                    </a>

                    <div class="sep"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="danger">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 17l5-5-5-5"/><path d="M20 12H9"/><path d="M12 20H6a2 2 0 01-2-2V6a2 2 0 012-2h6"/></svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </details>
        </div>
    </header>

    <main class="wrap">
        <section class="hero">
            <svg class="stars" viewBox="0 0 400 400" aria-hidden="true">
                <g fill="none" stroke="#7fd1c4" stroke-width="1" opacity=".55">
                    <path d="M60 60 L200 150 L330 80 L360 230 L230 300 L90 250 Z"/>
                    <path d="M200 150 L230 300 M60 60 L90 250 L230 300"/>
                </g>
                <g fill="#a9e5db">
                    <circle cx="60" cy="60" r="2.5"/><circle cx="200" cy="150" r="3.5"/>
                    <circle cx="330" cy="80" r="2.5"/><circle cx="360" cy="230" r="2.5"/>
                    <circle cx="230" cy="300" r="3.5"/><circle cx="90" cy="250" r="2.5"/>
                </g>
            </svg>
            <div class="inner">
                <div class="eyebrow">Selamat datang kembali</div>
                <h1>Halo, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}.</h1>
                <p>Anda sudah masuk dengan satu akun. Pilih sistem yang ingin dibuka — tidak perlu login ulang.</p>
                <div class="meta">
                    <span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 4v5c0 4-3 7-7 9-4-2-7-5-7-9V7z"/><path d="M9 12l2 2 4-4"/></svg>
                        Sesi aman
                    </span>
                    <span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/></svg>
                        {{ $apps->count() }} sistem tersedia
                    </span>
                </div>
            </div>
        </section>

        <div class="section-head" id="apps">
            <h2>Aplikasi Yayasan</h2>
            <span class="count">{{ str_pad($apps->count(), 2, '0', STR_PAD_LEFT) }} total</span>
        </div>

        @if ($apps->isEmpty())
            <div class="empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                <p style="margin:0;">Belum ada aplikasi yang tersedia. Administrator dapat menambahkannya di Panel Admin.</p>
            </div>
        @else
            <div class="grid">
                @foreach ($apps as $app)
                    <a class="app" href="{{ $app->url }}">
                        @if ($app->logoUrl())
                            <img class="tile" src="{{ $app->logoUrl() }}" alt="">
                        @else
                            <span class="tile-fallback" aria-hidden="true">{{ $app->initial() }}</span>
                        @endif
                        <span class="body">
                            <h3>{{ $app->name }}</h3>
                            <p>{{ $app->description ?: $app->url }}</p>
                            <span class="go">Buka <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="foot">
            <span>&copy; {{ date('Y') }} Yayasan Putra Harapan</span>
            <span style="flex:1"></span>
            <a href="{{ route('docs') }}">Panduan integrasi</a>
            <a href="{{ config('mdm.base_url') }}" target="_blank" rel="noopener">Master Data</a>
        </div>
    </main>

    <script>
        var account = document.querySelector('.account');
        if (account) {
            document.addEventListener('click', function (e) {
                if (account.open && !account.contains(e.target)) account.open = false;
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') account.open = false;
            });
        }
    </script>
</body>
</html>
