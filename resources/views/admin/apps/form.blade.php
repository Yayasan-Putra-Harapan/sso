@extends('layouts.admin')

@section('title', $app->exists ? 'Edit Aplikasi' : 'Tambah Aplikasi')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">{{ $app->exists ? 'Ubah' : 'Baru' }}</div>
            <h1>{{ $app->exists ? 'Edit Aplikasi' : 'Tambah Aplikasi' }}</h1>
            <p>Redirect URI dibentuk otomatis: <code class="chip mono">URL + {{ config('sso.callback_path') }}</code></p>
        </div>
        <a class="btn btn-sm btn-ghost" href="{{ route('admin.apps.index') }}">← Kembali</a>
    </div>

    <form method="POST"
          action="{{ $app->exists ? route('admin.apps.update', $app) : route('admin.apps.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if ($app->exists) @method('PUT') @endif

        <div class="card form-card">
            <div class="field">
                <label class="label" for="name">Nama Aplikasi</label>
                <input class="input" id="name" type="text" name="name" value="{{ old('name', $app->name) }}" placeholder="Contoh: Perpustakaan" required>
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="row2">
                <div class="field">
                    <label class="label" for="key">Key <span style="color:var(--muted);font-weight:500;">(opsional)</span></label>
                    <input class="input" id="key" type="text" name="key" value="{{ old('key', $app->key) }}" placeholder="sipus">
                    <div class="hint">Huruf kecil, angka, tanda hubung.</div>
                    @error('key')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label class="label" for="sort_order">Urutan</label>
                    <input class="input" id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $app->sort_order ?? 0) }}">
                </div>
            </div>

            <div class="field">
                <label class="label" for="url">URL Aplikasi</label>
                <input class="input" id="url" type="url" name="url" value="{{ old('url', $app->url) }}" placeholder="https://sipus.putraharapan.my.id" required>
                <div class="hint">Redirect URI: <span class="mono" id="redirect-preview">{{ rtrim(old('url', $app->url) ?? '', '/') }}{{ old('callback_path', $app->callback_path) ?: config('sso.callback_path') }}</span></div>
                @error('url')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label class="label" for="callback_path">Path Callback <span style="color:var(--muted);font-weight:500;">(opsional)</span></label>
                <input class="input" id="callback_path" type="text" name="callback_path" value="{{ old('callback_path', $app->callback_path) }}" placeholder="{{ config('sso.callback_path') }}">
                <div class="hint">Kosongkan untuk memakai default <code class="chip mono">{{ config('sso.callback_path') }}</code>. Contoh khusus: <code class="chip mono">/auth/sso/callback</code>.</div>
                @error('callback_path')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label class="label" for="description">Deskripsi <span style="color:var(--muted);font-weight:500;">(opsional)</span></label>
                <textarea class="textarea" id="description" name="description" placeholder="Sistem informasi perpustakaan">{{ old('description', $app->description) }}</textarea>
            </div>

            <div class="field">
                <label class="label" for="logo">Logo Aplikasi</label>
                @if ($app->logoUrl())
                    <div class="logo-preview">
                        <img src="{{ $app->logoUrl() }}" alt="">
                        <span class="hint" style="margin:0;">Logo saat ini</span>
                    </div>
                @endif
                <input class="input" id="logo" type="file" name="logo" accept="image/*">
                <div class="hint">PNG/JPG, maks 2MB. Kosongkan untuk mempertahankan logo.</div>
                @error('logo')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field" style="margin-bottom:4px;">
                <label class="check" for="is_active">
                    <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $app->is_active))>
                    Aktif — boleh dipakai login SSO
                </label>
            </div>

            <div style="display:flex;gap:10px;margin-top:22px;padding-top:20px;border-top:1px solid var(--line);">
                <button class="btn btn-primary" type="submit">{{ $app->exists ? 'Simpan Perubahan' : 'Simpan' }}</button>
                <a class="btn" href="{{ route('admin.apps.index') }}">Batal</a>
            </div>
        </div>
    </form>

    <script>
        var urlInput = document.getElementById('url');
        var callbackInput = document.getElementById('callback_path');
        var preview = document.getElementById('redirect-preview');
        var defaultSuffix = @json(config('sso.callback_path'));
        function updateRedirectPreview() {
            var base = urlInput.value.replace(/\/+$/, '') || 'https://…';
            var path = callbackInput.value.trim();
            if (path && !path.startsWith('/')) {
                path = '/' + path;
            }
            preview.textContent = base + (path || defaultSuffix);
        }
        urlInput.addEventListener('input', updateRedirectPreview);
        callbackInput.addEventListener('input', updateRedirectPreview);
    </script>
@endsection
