<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — SSO Yayasan Putra Harapan</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo-yayasan.jpg') }}">
    @include('partials.theme')
    <style>
        body {
            margin: 0; min-height: 100vh;
            font-family: var(--font-sans); color: var(--text);
            background: var(--paper);
        }
        .shell { display: grid; grid-template-columns: 1.05fr 1fr; min-height: 100vh; }

        /* Brand panel */
        .brand-panel {
            position: relative; overflow: hidden;
            background: radial-gradient(120% 120% at 0% 0%, #12524b 0%, #0c3b37 55%, #082b28 100%);
            color: #eaf3f0;
            padding: clamp(28px, 5vw, 64px);
            display: flex; flex-direction: column; justify-content: space-between; gap: 40px;
        }
        .brand-panel .stars { position: absolute; inset: 0; width: 100%; height: 100%; opacity: .5; }
        .brand-top { position: relative; display: flex; align-items: center; gap: 14px; }
        .brand-top img { width: 52px; height: 52px; object-fit: contain; background: #fff; border-radius: 14px; padding: 5px; }
        .brand-top .wordmark strong { display: block; font-size: 16px; letter-spacing: -.01em; }
        .brand-top .wordmark span { font-size: 11px; letter-spacing: .18em; text-transform: uppercase; color: #9fc3bd; font-family: var(--font-mono); }

        .brand-hero { position: relative; max-width: 30ch; }
        .brand-hero h1 { font-size: clamp(26px, 3.4vw, 40px); line-height: 1.08; letter-spacing: -.02em; margin: 0 0 16px; font-weight: 800; }
        .brand-hero h1 em { font-style: normal; color: #ffb98f; }
        .brand-hero p { margin: 0; font-size: 15px; line-height: 1.6; color: #b9d3ce; }

        .brand-foot { position: relative; display: flex; flex-wrap: wrap; gap: 10px 22px; font-size: 12.5px; color: #9fc3bd; }
        .brand-foot span { display: inline-flex; align-items: center; gap: 7px; }
        .brand-foot svg { width: 15px; height: 15px; }

        /* Form panel */
        .form-panel { display: flex; align-items: center; justify-content: center; padding: clamp(24px, 5vw, 56px); }
        .form-card { width: 100%; max-width: 400px; }
        .form-card .eyebrow { margin-bottom: 12px; }
        .form-card h2 { font-size: 24px; letter-spacing: -.02em; margin: 0 0 8px; }
        .form-card .sub { color: var(--muted); font-size: 14px; margin: 0 0 26px; }

        .field { margin-bottom: 16px; }
        .field-head { display: flex; align-items: baseline; justify-content: space-between; }
        .field-head a { font-size: 12.5px; font-weight: 600; }

        .check { display: inline-flex; align-items: center; gap: 9px; font-size: 13px; color: var(--muted); cursor: pointer; }
        .check input { width: 16px; height: 16px; accent-color: var(--brand); }

        .form-card .btn-primary { margin-top: 8px; }

        .managed { margin-top: 26px; padding-top: 20px; border-top: 1px solid var(--line);
            display: flex; align-items: center; gap: 10px; font-size: 12.5px; color: var(--muted); }
        .managed svg { width: 16px; height: 16px; color: var(--brand); }

        @media (max-width: 860px) {
            .shell { grid-template-columns: 1fr; }
            .brand-panel { padding: 26px 24px; gap: 26px; }
            .brand-hero h1 { font-size: 26px; }
            .brand-panel .stars { opacity: .35; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#form">Langsung ke formulir</a>
    <div class="shell">
        <section class="brand-panel" aria-label="Tentang SSO">
            <svg class="stars" viewBox="0 0 600 700" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <g fill="none" stroke="#7fd1c4" stroke-width="1" opacity=".5">
                    <path d="M120 90 L300 210 L470 120 L520 320 L360 430 L180 360 Z"/>
                    <path d="M300 210 L340 360 L520 320 M120 90 L180 360 L340 360"/>
                </g>
                <g fill="#a9e5db">
                    <circle cx="120" cy="90" r="3"/><circle cx="300" cy="210" r="4"/>
                    <circle cx="470" cy="120" r="3"/><circle cx="520" cy="320" r="3"/>
                    <circle cx="360" cy="430" r="4"/><circle cx="180" cy="360" r="3"/>
                    <circle cx="340" cy="360" r="2.5"/>
                </g>
            </svg>

            <div class="brand-top">
                <img src="{{ asset('img/logo-yayasan.jpg') }}" alt="Logo Yayasan Putra Harapan">
                <div class="wordmark">
                    <strong>Yayasan Putra Harapan</strong>
                    <span>Single Sign-On</span>
                </div>
            </div>

            <div class="brand-hero">
                <h1>Satu akun, untuk <em>seluruh</em> sistem yayasan.</h1>
                <p>Masuk sekali di sini untuk mengakses Master Data, Akademik, LMS, Perpustakaan, Keuangan, dan lainnya.</p>
            </div>

            <div class="brand-foot">
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 4v5c0 4-3 7-7 9-4-2-7-5-7-9V7z"/><path d="M9 12l2 2 4-4"/></svg>
                    Aman & terverifikasi
                </span>
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                    Data dari Master Data
                </span>
            </div>
        </section>

        <section class="form-panel" id="form">
            <div class="form-card">
                <div class="eyebrow">Portal SSO</div>
                <h2>Masuk ke akun Anda</h2>
                <p class="sub">Gunakan email atau username yayasan yang terdaftar di Master Data.</p>

                @if ($errors->any())
                    <div class="alert alert-err" role="alert" style="margin-bottom:18px;">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf
                    <div class="field">
                        <label class="label" for="login">Email atau Username</label>
                        <input class="input" id="login" type="text" name="login" value="{{ old('login') }}"
                               placeholder="nama@yayasan.ac.id" autocomplete="username" autofocus required
                               @error('login') aria-invalid="true" @enderror>
                    </div>

                    <div class="field">
                        <div class="field-head">
                            <label class="label" for="password">Kata Sandi</label>
                            <a href="{{ config('mdm.base_url') }}/forgot-password" target="_blank" rel="noopener">Lupa kata sandi?</a>
                        </div>
                        <input class="input" id="password" type="password" name="password" placeholder="Masukkan kata sandi"
                               autocomplete="current-password" required>
                    </div>

                    <label class="check" style="margin-bottom:20px;">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        Ingat saya di perangkat ini
                    </label>

                    <button class="btn btn-primary btn-block" type="submit">Masuk ke Portal</button>
                </form>

                <div class="managed">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M7 14h4"/></svg>
                    Akun dikelola oleh <a href="{{ config('mdm.base_url') }}" target="_blank" rel="noopener">Master Data</a>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
