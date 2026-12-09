@extends('layouts.admin')

@section('title', 'Aplikasi')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">Kelola</div>
            <h1>Aplikasi</h1>
            <p>Aplikasi yang terhubung ke SSO sebagai OAuth/OIDC client.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.apps.create') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            Tambah Aplikasi
        </a>
    </div>

    @if ($apps->isEmpty())
        <div class="card" style="padding:40px 24px;text-align:center;">
            <p style="margin:0 0 14px;color:var(--muted);">Belum ada aplikasi terdaftar.</p>
            <a class="btn btn-primary" href="{{ route('admin.apps.create') }}">Tambah Aplikasi</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Aplikasi</th>
                        <th>URL &amp; Redirect</th>
                        <th>Client ID</th>
                        <th>Status</th>
                        <th style="text-align:right;white-space:nowrap;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($apps as $app)
                        <tr>
                            <td>
                                <div class="app-cell">
                                    @if ($app->logoUrl())
                                        <img class="app-logo" src="{{ $app->logoUrl() }}" alt="">
                                    @else
                                        <span class="app-initial">{{ $app->initial() }}</span>
                                    @endif
                                    <span class="meta">
                                        <strong>{{ $app->name }}</strong>
                                        <span>{{ $app->description ? \Illuminate\Support\Str::limit($app->description, 46) : $app->key }}</span>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div><code class="chip mono">{{ $app->url }}</code></div>
                                <div class="hint" style="margin-top:4px;">→ <span class="mono">{{ $app->redirectUri() }}</span></div>
                            </td>
                            <td>
                                @if ($app->client_id)
                                    <code class="chip mono" title="{{ $app->client_id }}">{{ \Illuminate\Support\Str::substr($app->client_id, 0, 8) }}…</code>
                                @else
                                    <span style="color:var(--muted);">—</span>
                                @endif
                            </td>
                            <td><span class="pill {{ $app->is_active ? 'pill-on' : 'pill-off' }}">{{ $app->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td>
                                <div class="actions" style="justify-content:flex-end;flex-wrap:nowrap;">
                                    <a class="btn btn-sm" href="{{ route('admin.apps.edit', $app) }}">Edit</a>

                                    <form method="POST" action="{{ route('admin.apps.toggle', $app) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm" type="submit" title="{{ $app->is_active ? 'Nonaktifkan aplikasi' : 'Aktifkan aplikasi' }}">
                                            {{ $app->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.apps.rotate', $app) }}" onsubmit="return confirm('Rotasi secret? Secret lama langsung tidak berlaku.')">
                                        @csrf
                                        <button class="btn btn-sm" type="submit" title="Rotasi client secret" aria-label="Rotasi client secret {{ $app->name }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11a8 8 0 10-2.3 5.7"/><path d="M20 4v7h-7"/></svg>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.apps.destroy', $app) }}" onsubmit="return confirm('Hapus aplikasi {{ $app->name }}? Client OAuth ikut terhapus.')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit" title="Hapus aplikasi" aria-label="Hapus aplikasi {{ $app->name }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
