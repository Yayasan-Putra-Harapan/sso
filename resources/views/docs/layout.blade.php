<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dokumentasi SSO — Yayasan Putra Harapan</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo-yayasan.jpg') }}">
    @include('partials.theme')
    <style>
        body { margin: 0; background: var(--paper); color: var(--text); font-family: var(--font-sans); }

        .topbar { position: fixed; inset: 0 0 auto 0; height: 60px; z-index: 30;
            display: flex; align-items: center; gap: 12px; padding: 0 22px;
            background: rgba(246,244,239,.86); backdrop-filter: saturate(140%) blur(10px); border-bottom: 1px solid var(--line); }
        .topbar img { width: 34px; height: 34px; object-fit: contain; background: #fff; border-radius: 9px; padding: 2px; border: 1px solid var(--line); }
        .topbar .t { font-weight: 700; font-size: 14.5px; letter-spacing: -.01em; }
        .topbar .sub { font-size: 10.5px; letter-spacing: .16em; text-transform: uppercase; color: var(--muted); font-family: var(--font-mono); }
        .topbar .spacer { flex: 1; }
        .menu-btn { display: none; background: #fff; border: 1px solid var(--line-strong); border-radius: 8px; width: 36px; height: 36px; cursor: pointer; font-size: 15px; }
        .topbar .btn { min-height: 36px; }

        .sidebar { position: fixed; top: 60px; bottom: 0; left: 0; width: 268px; overflow-y: auto;
            background: #fffdf9; border-right: 1px solid var(--line); padding: 14px 10px 40px; }
        .sidebar .grp { font-family: var(--font-mono); font-size: 10px; letter-spacing: .16em; text-transform: uppercase;
            color: var(--accent-ink); padding: 16px 12px 7px; }
        .sidebar a { display: block; color: #3d4c48; padding: 7px 12px; border-radius: 8px; font-size: 13.5px;
            border-left: 2px solid transparent; transition: background .14s var(--ease), color .14s var(--ease); }
        .sidebar a:hover { background: #f4f1ea; color: var(--ink); text-decoration: none; }
        .sidebar a.active { background: var(--brand-tint); color: var(--brand-strong); border-left-color: var(--brand); font-weight: 600; }

        .content { margin-left: 268px; padding: 60px 0 90px; }
        .doc { max-width: 880px; margin: 0 auto; padding: 30px 34px; }
        .doc h1 { font-size: 30px; letter-spacing: -.025em; margin: 0 0 8px; }
        .doc h2 { font-size: 21px; letter-spacing: -.02em; margin: 46px 0 10px; padding-top: 10px; scroll-margin-top: 80px; }
        .doc h2::before { content: ""; display: block; width: 34px; height: 3px; background: var(--accent); border-radius: 2px; margin-bottom: 12px; }
        .doc h3 { font-size: 15.5px; margin: 26px 0 8px; letter-spacing: -.01em; }
        .doc p, .doc li { font-size: 14.5px; line-height: 1.75; color: #26332f; }
        .doc ul, .doc ol { padding-left: 22px; }
        .doc code:not(pre code) { background: #eef1ee; padding: 2px 6px; border-radius: 5px; font-size: 12.5px; font-family: var(--font-mono); color: #24403a; }
        .table-scroll { overflow-x: auto; margin: 14px 0; border-radius: var(--radius); }
        .doc table { width: 100%; border-collapse: collapse; margin: 0; font-size: 13.5px; background: #fff; box-shadow: var(--shadow-sm); }
        .doc th, .doc td { border-bottom: 1px solid var(--line); padding: 10px 13px; text-align: left; vertical-align: top; }
        .doc th { background: #faf8f4; font-size: 11px; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); }
        .doc tr:last-child td { border-bottom: 0; }
        .doc table code { white-space: nowrap; }

        .callout { border-radius: var(--radius-sm); padding: 14px 16px; margin: 18px 0; font-size: 14px; line-height: 1.6; border: 1px solid transparent; }
        .callout-info { background: #eef4f8; border-color: #cfe1ec; }
        .callout-warn { background: var(--warn-tint); border-color: #f0dca8; }
        .callout-ok { background: var(--ok-tint); border-color: #bfe6d0; }

        .method { display: inline-block; font-size: 10.5px; font-weight: 800; letter-spacing: .05em; padding: 3px 8px; border-radius: 6px; color: #fff; font-family: var(--font-mono); }
        .m-get { background: #1f5fad; } .m-post { background: #147a45; } .m-both { background: #6b46a8; }
        .endpoint { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin: 8px 0 12px; }
        .endpoint .path { font-family: var(--font-mono); font-size: 13.5px; background: #eef1ee; padding: 6px 10px; border-radius: 7px; color: #24403a; }

        .code-wrap { position: relative; margin: 14px 0; }
        .code-wrap .lang { position: absolute; top: 9px; left: 13px; font-size: 10px; color: #8fb6b0; text-transform: uppercase; letter-spacing: .1em; font-family: var(--font-mono); z-index: 1; }
        .code-wrap button.copy { position: absolute; top: 8px; right: 8px; font-size: 11px; background: rgba(255,255,255,.08);
            color: #cfe3df; border: 1px solid rgba(255,255,255,.18); border-radius: 6px; padding: 4px 9px; cursor: pointer; transition: background .14s var(--ease); }
        .code-wrap button.copy:hover { background: rgba(255,255,255,.16); }
        pre { background: #0c2b28; color: #e4efec; border-radius: var(--radius); padding: 36px 16px 16px; overflow-x: auto;
            font-size: 12.8px; line-height: 1.65; margin: 0; border: 1px solid #0a2422; }
        pre code { font-family: var(--font-mono); }

        .flow { display: grid; gap: 11px; margin: 18px 0; }
        .flow .step { display: flex; gap: 12px; align-items: flex-start; }
        .flow .n { flex: 0 0 auto; width: 26px; height: 26px; border-radius: 50%; background: var(--brand); color: #fff;
            display: grid; place-items: center; font-size: 12.5px; font-weight: 700; font-family: var(--font-mono); }
        .flow .step p { margin: 1px 0; font-size: 14px; }

        .to-top { position: fixed; right: 22px; bottom: 22px; background: var(--brand); color: #fff; border: 0;
            width: 42px; height: 42px; border-radius: 50%; cursor: pointer; font-size: 17px; box-shadow: var(--shadow-lg); }
        .to-top:hover { background: var(--brand-strong); }

        .topbar .id { min-width: 0; }
        .topbar .t { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); transition: transform .2s var(--ease); }
            .sidebar.open { transform: none; z-index: 40; }
            .content { margin-left: 0; }
            .doc { padding: 20px; }
            .menu-btn { display: inline-block; }
        }
        @media (max-width: 680px) {
            .topbar { padding: 0 14px; gap: 10px; }
            .topbar .sub { display: none; }
            .topbar .badge { display: none; }
            .topbar .t { font-size: 13.5px; }
            .topbar img { width: 30px; height: 30px; }
            .topbar .btn { padding: 6px 10px; min-height: 34px; }
            .to-top { right: 16px; bottom: 16px; }
        }
        @media (max-width: 380px) {
            .topbar .btn { display: none; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#doc">Langsung ke konten</a>

    <div class="topbar">
        <button class="menu-btn" onclick="document.querySelector('.sidebar').classList.toggle('open')" aria-label="Buka menu">☰</button>
        <img src="{{ asset('img/logo-yayasan.jpg') }}" alt="Yayasan Putra Harapan">
        <div class="id">
            <div class="t">Dokumentasi SSO</div>
            <div class="sub">Putra Harapan</div>
        </div>
        <div class="spacer"></div>
        <span class="badge">OpenID Connect</span>
        <a class="btn btn-sm" href="{{ route('home') }}">Ke Portal</a>
    </div>

    <aside class="sidebar">
        @foreach ($nav as $group => $items)
            <div class="grp">{{ $group }}</div>
            @foreach ($items as $id => $label)
                <a href="#{{ $id }}" data-nav="{{ $id }}">{{ $label }}</a>
            @endforeach
        @endforeach
    </aside>

    <main class="content">
        <div class="doc" id="doc">
            @yield('content')
        </div>
    </main>

    <button class="to-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Ke atas" aria-label="Ke atas">↑</button>

    <script>
        document.querySelectorAll('.doc table').forEach(function (table) {
            var wrap = document.createElement('div');
            wrap.className = 'table-scroll';
            table.parentNode.insertBefore(wrap, table);
            wrap.appendChild(table);
        });

        document.querySelectorAll('.code-wrap').forEach(function (wrap) {
            var btn = wrap.querySelector('button.copy');
            if (!btn) return;
            btn.addEventListener('click', function () {
                var text = wrap.querySelector('pre').innerText;
                navigator.clipboard.writeText(text).then(function () {
                    btn.textContent = 'Tersalin';
                    setTimeout(function () { btn.textContent = 'Salin'; }, 1500);
                });
            });
        });

        var links = Array.prototype.slice.call(document.querySelectorAll('.sidebar a[data-nav]'));
        var sections = links.map(function (a) { return document.getElementById(a.dataset.nav); });
        function spy() {
            var pos = window.scrollY + 90;
            var current = sections[0];
            sections.forEach(function (s) { if (s && s.offsetTop <= pos) current = s; });
            links.forEach(function (a) { a.classList.toggle('active', current && a.dataset.nav === current.id); });
        }
        window.addEventListener('scroll', spy);
        spy();
    </script>
</body>
</html>
