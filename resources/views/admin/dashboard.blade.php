@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">Ringkasan</div>
            <h1>Dashboard</h1>
            <p>Kondisi singkat sistem SSO yayasan.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.apps.create') }}">Tambah Aplikasi</a>
    </div>

    <div class="stat-grid" style="margin-bottom:26px;">
        <div class="card stat">
            <div class="lbl">Total Aplikasi
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            </div>
            <div class="num">{{ $appCount }}</div>
        </div>
        <div class="card stat">
            <div class="lbl">Aktif
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
            </div>
            <div class="num" style="color:var(--ok);">{{ $activeCount }}</div>
        </div>
        <div class="card stat accent">
            <div class="lbl">Nonaktif
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M6 6l12 12"/></svg>
            </div>
            <div class="num" style="color:var(--accent-ink);">{{ $inactiveCount }}</div>
        </div>
        <div class="card stat">
            <div class="lbl">Pengguna
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
            </div>
            <div class="num">{{ $userCount }}</div>
        </div>
    </div>

    <div class="page-head" style="margin-bottom:14px;">
        <h2 style="font-size:16px;margin:0;">Aplikasi terbaru</h2>
        <a class="btn btn-sm" href="{{ route('admin.apps.index') }}">Lihat semua</a>
    </div>

    @if ($recentApps->isEmpty())
        <div class="card" style="padding:32px;text-align:center;color:var(--muted);">
            Belum ada aplikasi. <a href="{{ route('admin.apps.create') }}">Tambah aplikasi pertama</a>.
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Aplikasi</th><th>URL</th><th>Status</th><th>Diperbarui</th></tr>
                </thead>
                <tbody>
                    @foreach ($recentApps as $app)
                        <tr>
                            <td>
                                <div class="app-cell">
                                    @if ($app->logoUrl())
                                        <img class="app-logo" src="{{ $app->logoUrl() }}" alt="">
                                    @else
                                        <span class="app-initial">{{ $app->initial() }}</span>
                                    @endif
                                    <span class="meta"><strong>{{ $app->name }}</strong><span>{{ $app->key }}</span></span>
                                </div>
                            </td>
                            <td><code class="chip mono">{{ $app->url }}</code></td>
                            <td><span class="pill {{ $app->is_active ? 'pill-on' : 'pill-off' }}">{{ $app->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td style="color:var(--muted);">{{ $app->updated_at?->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
