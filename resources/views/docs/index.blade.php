@extends('docs.layout')

@section('content')
<h1>Dokumentasi SSO Yayasan Putra Harapan</h1>
<p>Panduan lengkap untuk mengintegrasikan aplikasi Anda dengan <strong>Single Sign-On (SSO)</strong> yayasan.
SSO ini berbasis standar <strong>OpenID Connect 1.0</strong> (di atas OAuth 2.0). Identitas pengguna bersumber dari
<strong>Master Data (MDM)</strong>, sehingga aplikasi tidak perlu lagi menyimpan atau memverifikasi password sendiri.</p>

<div class="callout callout-info">
    <strong>Ringkasnya:</strong> pengguna login sekali di portal SSO, lalu setiap aplikasi menerima identitas pengguna
    melalui <em>Authorization Code Flow</em>. Anda hanya perlu membuat satu route callback di aplikasi Anda.
</div>

<h2 id="pendahuluan">Pendahuluan</h2>
<h3>Istilah</h3>
<table>
    <thead><tr><th>Istilah</th><th>Arti</th></tr></thead>
    <tbody>
        <tr><td><strong>Portal SSO (OP)</strong></td><td>Server ini. Bertindak sebagai <em>OpenID Provider</em>: menangani login, consent, dan penerbitan token.</td></tr>
        <tr><td><strong>Aplikasi (RP)</strong></td><td>Sistem Anda (LMS, SIAKRE, SIPUS, dll). Bertindak sebagai <em>Relying Party</em> yang meminta identitas ke portal.</td></tr>
        <tr><td><strong>Master Data (MDM)</strong></td><td>Sumber data pengguna. Portal meneruskan kredensial login ke MDM.</td></tr>
        <tr><td><strong>Issuer</strong></td><td>Base URL portal SSO. Nilai ini dipakai untuk validasi token (klaim <code>iss</code>).</td></tr>
        <tr><td><strong>Client ID / Secret</strong></td><td>Kredensial milik aplikasi Anda, didapat dari panel admin SSO.</td></tr>
        <tr><td><strong>sub</strong></td><td>ID unik pengguna (samadengan ID user Master Data). Ini kunci identitas yang harus Anda simpan.</td></tr>
    </tbody>
</table>

<h3>Informasi Portal</h3>
<table>
    <tbody>
        <tr><th>Issuer</th><td><code>{{ $issuer }}</code></td></tr>
        <tr><th>Discovery</th><td><code>{{ $issuer }}/.well-known/openid-configuration</code></td></tr>
        <tr><th>Redirect URI aplikasi</th><td><code>{{ '{URL_APLIKASI}' }}{{ config('sso.callback_path') }}</code> (default; bisa beda per aplikasi — lihat <a href="#mendaftarkan-aplikasi">Mendaftarkan Aplikasi</a>)</td></tr>
        <tr><th>Scope default</th><td><code>openid profile email mdm</code></td></tr>
        <tr><th>Algoritma ID Token</th><td><code>RS256</code></td></tr>
        <tr><th>Grant type</th><td><code>authorization_code</code>, <code>refresh_token</code></td></tr>
        <tr><th>PKCE</th><td>Didukung (<code>S256</code>)</td></tr>
    </tbody>
</table>

<h2 id="arsitektur">Arsitektur &amp; Alur</h2>
<p>Alur login yang terjadi:</p>
<div class="flow">
    <div class="step"><span class="n">1</span><p>Pengguna membuka aplikasi Anda dan menekan tombol "Masuk dengan SSO".</p></div>
    <div class="step"><span class="n">2</span><p>Aplikasi mengarahkan browser ke <code>/oauth/authorize</code> di portal SSO dengan <code>client_id</code>, <code>redirect_uri</code>, <code>scope</code>, dan <code>state</code>.</p></div>
    <div class="step"><span class="n">3</span><p>Jika pengguna belum login, portal menampilkan halaman login. Portal memverifikasi kredensial ke Master Data.</p></div>
    <div class="step"><span class="n">4</span><p>Untuk aplikasi internal yayasan yang aktif, persetujuan (consent) dilewati otomatis dan portal langsung mengembalikan <code>code</code> ke <code>redirect_uri</code> aplikasi.</p></div>
    <div class="step"><span class="n">5</span><p>Aplikasi (server-side) menukar <code>code</code> menjadi <code>access_token</code> + <code>id_token</code> di <code>/oauth/token</code>.</p></div>
    <div class="step"><span class="n">6</span><p>Aplikasi memvalidasi <code>id_token</code> (tanda tangan via JWKS, <code>iss</code>, <code>aud</code>, <code>exp</code>, <code>nonce</code>), lalu membuat sesi login lokal.</p></div>
</div>

<div class="callout callout-warn">
    <strong>Penting:</strong> kode <code>code</code> hanya bisa dipakai sekali dan berumur singkat. Penukaran <code>code</code>
    harus dilakukan dari <strong>server aplikasi</strong> (bukan browser), karena membutuhkan <code>client_secret</code>.
</div>

<h2 id="mendaftarkan-aplikasi">Mendaftarkan Aplikasi</h2>
<p>Setiap aplikasi harus terdaftar di portal agar mendapat <code>client_id</code> dan <code>client_secret</code>.</p>
<ol>
    <li>Login ke portal SSO dengan akun ber-role <code>superadmin</code>/<code>admin</code>.</li>
    <li>Buka <strong>Panel Admin → Aplikasi → Tambah Aplikasi</strong>.</li>
    <li>Isi <strong>Nama</strong>, <strong>URL Aplikasi</strong> (mis. <code>https://lms.putraharapan.my.id</code>), dan <strong>Logo</strong> (opsional).</li>
    <li>Simpan. <strong>Client ID</strong> dan <strong>Client Secret</strong> ditampilkan <strong>sekali</strong>.</li>
</ol>
<div class="callout callout-warn">
    <strong>Redirect URI</strong> dibentuk otomatis dari <code>URL Aplikasi + {{ config('sso.callback_path') }}</code>.
    Pastikan aplikasi Anda menangani path tersebut. Jika secret hilang atau bocor, gunakan
    <strong>Aplikasi → Rotasi Secret</strong>.
</div>
<p>Sebagian aplikasi memakai path callback berbeda (contoh: Portal Yayasan memakai
<code>/auth/sso/callback</code>). Untuk itu, aplikasi dapat didefinisikan dengan <code>callback_path</code> sendiri —
entah di <code>config/sso.php</code> (lalu jalankan <code>php artisan sso:clients</code>) atau diubah lewat data aplikasi.
Nilai akhirnya selalu:</p>
<div class="code-wrap"><span class="lang">Aturan Redirect URI</span><button class="copy">Salin</button>
@verbatim<pre><code>redirect_uri = rtrim(URL_APLIKASI, '/') + (callback_path aplikasi ?? callback_path global)</code></pre>@endverbatim
</div>

<h2 id="discovery">Discovery &amp; Base URL</h2>
<div class="endpoint"><span class="method m-get">GET</span><span class="path">/.well-known/openid-configuration</span></div>
<p>Dokumen discovery berisi seluruh endpoint dan kemampuan server. Gunakan nilai dari sini agar aplikasi selalu sinkron.</p>
<div class="code-wrap"><span class="lang">Response (ringkas)</span><button class="copy">Salin</button>
@verbatim<pre><code>{
  "issuer": "https://sso.putraharapan.my.id",
  "authorization_endpoint": "https://sso.putraharapan.my.id/oauth/authorize",
  "token_endpoint": "https://sso.putraharapan.my.id/oauth/token",
  "userinfo_endpoint": "https://sso.putraharapan.my.id/oauth/userinfo",
  "jwks_uri": "https://sso.putraharapan.my.id/.well-known/jwks.json",
  "end_session_endpoint": "https://sso.putraharapan.my.id/oauth/logout",
  "revocation_endpoint": "https://sso.putraharapan.my.id/oauth/revoke",
  "response_types_supported": ["code"],
  "id_token_signing_alg_values_supported": ["RS256"],
  "scopes_supported": ["openid", "profile", "email", "mdm"],
  "code_challenge_methods_supported": ["S256"],
  "grant_types_supported": ["authorization_code", "refresh_token", "client_credentials"]
}</code></pre>@endverbatim
</div>

<h2 id="alur-authorization-code">Alur Authorization Code</h2>
<p>Parameter saat mengarahkan pengguna ke endpoint otorisasi:</p>
<table>
    <thead><tr><th>Parameter</th><th>Wajib</th><th>Keterangan</th></tr></thead>
    <tbody>
        <tr><td><code>response_type</code></td><td>Ya</td><td>Selalu <code>code</code>.</td></tr>
        <tr><td><code>client_id</code></td><td>Ya</td><td>Client ID aplikasi Anda.</td></tr>
        <tr><td><code>redirect_uri</code></td><td>Ya</td><td>Harus sama persis dengan yang terdaftar.</td></tr>
        <tr><td><code>scope</code></td><td>Ya</td><td><code>openid profile email mdm</code> (spasi dipisah, URL-encode).</td></tr>
        <tr><td><code>state</code></td><td>Disarankan</td><td>Nilai acak anti-CSRF; dicocokkan saat callback.</td></tr>
        <tr><td><code>nonce</code></td><td>Disarankan</td><td>Nilai acak; akan dikembalikan di <code>id_token</code> untuk mencegah replay.</td></tr>
        <tr><td><code>code_challenge</code> / <code>code_challenge_method</code></td><td>Opsional</td><td>PKCE (metode <code>S256</code>).</td></tr>
    </tbody>
</table>

<h2 id="endpoint-authorize">Endpoint: Authorize</h2>
<div class="endpoint"><span class="method m-get">GET</span><span class="path">/oauth/authorize</span></div>
<p>Menampilkan login &amp; consent, lalu mengembalikan <code>code</code> ke <code>redirect_uri</code>.</p>
<div class="code-wrap"><span class="lang">Redirect ke portal</span><button class="copy">Salin</button>
@verbatim<pre><code>https://sso.putraharapan.my.id/oauth/authorize
  ?response_type=code
  &client_id=CLIENT_ID
  &redirect_uri=https%3A%2F%2Flms.putraharapan.my.id%2Fauth%2Fcallback
  &scope=openid%20profile%20email%20mdm
  &state=STATE_ACAK
  &nonce=NONCE_ACAK</code></pre>@endverbatim
</div>
<p>Jika berhasil, browser kembali ke aplikasi:</p>
<div class="code-wrap"><span class="lang">Callback</span><button class="copy">Salin</button>
@verbatim<pre><code>https://lms.putraharapan.my.id/auth/callback?code=CODE&state=STATE_ACAK</code></pre>@endverbatim
</div>
<p>Jika gagal, portal mengirim <code>error</code> (mis. <code>access_denied</code>). Selalu cek <code>state</code> sama dengan yang Anda kirim.</p>

<h2 id="endpoint-token">Endpoint: Token</h2>
<div class="endpoint"><span class="method m-post">POST</span><span class="path">/oauth/token</span></div>
<p>Tukar <code>code</code> menjadi token. Gunakan <code>application/x-www-form-urlencoded</code>. Autentikasi client via <code>client_id</code> + <code>client_secret</code>.</p>
<table>
    <thead><tr><th>Parameter</th><th>Keterangan</th></tr></thead>
    <tbody>
        <tr><td><code>grant_type</code></td><td><code>authorization_code</code></td></tr>
        <tr><td><code>client_id</code>, <code>client_secret</code></td><td>Kredensial aplikasi</td></tr>
        <tr><td><code>code</code></td><td>Kode dari callback</td></tr>
        <tr><td><code>redirect_uri</code></td><td>Harus sama saat authorize</td></tr>
        <tr><td><code>code_verifier</code></td><td>Hanya jika memakai PKCE</td></tr>
    </tbody>
</table>
<div class="code-wrap"><span class="lang">Response</span><button class="copy">Salin</button>
@verbatim<pre><code>{
  "token_type": "Bearer",
  "expires_in": 900,
  "access_token": "eyJ0eXAiOiJKV1Qi...",
  "refresh_token": "def50200...",
  "id_token": "eyJhbGciOiJSUzI1Ni... .eyJzdWIiOiIxIn0... .signature"
}</code></pre>@endverbatim
</div>
<p>Untuk memperbarui token tanpa login ulang:</p>
<div class="code-wrap"><span class="lang">Refresh</span><button class="copy">Salin</button>
@verbatim<pre><code>POST /oauth/token
grant_type=refresh_token
&refresh_token=REFRESH_TOKEN
&client_id=CLIENT_ID
&client_secret=CLIENT_SECRET</code></pre>@endverbatim
</div>

<h2 id="endpoint-userinfo">Endpoint: UserInfo</h2>
<div class="endpoint"><span class="method m-both">GET / POST</span><span class="path">/oauth/userinfo</span></div>
<p>Mengembalikan klaim pengguna sesuai scope. Kirim <code>access_token</code> sebagai Bearer.</p>
<div class="code-wrap"><span class="lang">Response</span><button class="copy">Salin</button>
@verbatim<pre><code>{
  "sub": "1",
  "name": "Administrator Yayasan",
  "nickname": "Administrator Yayasan",
  "email": "admin@yayasan.ac.id",
  "email_verified": true,
  "role": "superadmin",
  "is_aktif": true,
  "updated_at": 1796779273
}</code></pre>@endverbatim
</div>
<div class="callout callout-info">
    <strong>sub</strong> adalah ID pengguna di Master Data. Gunakan ini sebagai kunci identitas di database aplikasi Anda.
</div>

<h2 id="endpoint-jwks">Endpoint: JWKS</h2>
<div class="endpoint"><span class="method m-get">GET</span><span class="path">/.well-known/jwks.json</span></div>
<p>Berisi kunci publik (RSA) untuk memverifikasi tanda tangan <code>id_token</code> dengan algoritma <code>RS256</code>.
Response berupa <code>{"keys":[{"kty":"RSA","alg":"RS256","use":"sig","kid":"…","n":"…","e":"AQAB"}]}</code>.</p>
<div class="callout callout-warn">
    <strong>Perhatian:</strong> saat ini <code>id_token</code> yang diterbitkan <strong>tidak menyertakan header
    <code>kid</code></strong>. Karena itu jangan memilih kunci hanya berdasarkan <code>kid</code> — jika header tidak
    punya <code>kid</code>, gunakan satu-satunya kunci di JWKS. Contoh penanganan ada di bagian
    <a href="#verifikasi-id-token">Verifikasi ID Token</a>.
</div>

<h2 id="endpoint-logout">Endpoint: Logout</h2>
<div class="endpoint"><span class="method m-both">GET / POST</span><span class="path">/oauth/logout</span></div>
<p>RP-Initiated Logout, untuk mengakhiri sesi di portal SSO. Kirim <code>client_id</code> dan (opsional)
<code>post_logout_redirect_uri</code>:</p>
<div class="code-wrap"><span class="lang">Redirect logout</span><button class="copy">Salin</button>
@verbatim<pre><code>https://sso.putraharapan.my.id/oauth/logout
  ?client_id=CLIENT_ID
  &post_logout_redirect_uri=https%3A%2F%2Flms.putraharapan.my.id%2Fauth%2Fcallback</code></pre>@endverbatim
</div>
<div class="callout callout-warn">
    <strong>Penting:</strong> <code>post_logout_redirect_uri</code> harus <strong>sama persis</strong> dengan salah satu
    <code>redirect_uri</code> yang terdaftar untuk aplikasi Anda. Jika tidak cocok, SSO mengabaikannya dan hanya
    mengakhiri sesi lalu kembali ke beranda SSO. Bila Anda tidak butuh kembali ke aplikasi, cukup panggil
    <code>/oauth/logout</code> tanpa parameter apa pun.
</div>
<p>Setelah logout, aplikasi Anda juga harus menghapus sesi login lokalnya sendiri.</p>

<h2 id="klaim">Klaim (Claims)</h2>
<p>Klaim yang dikembalikan bergantung pada <code>scope</code> yang diminta:</p>
<table>
    <thead><tr><th>Klaim</th><th>Scope</th><th>Contoh</th><th>Keterangan</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>openid</td><td><code>"1"</code></td><td>ID user Master Data (wajib)</td></tr>
        <tr><td><code>name</code></td><td>profile</td><td><code>"Budi Santoso"</code></td><td>Nama lengkap</td></tr>
        <tr><td><code>nickname</code></td><td>profile</td><td><code>"Budi"</code></td><td>Nama panggilan</td></tr>
        <tr><td><code>updated_at</code></td><td>profile</td><td><code>1796779273</code></td><td>Waktu update profil (unix)</td></tr>
        <tr><td><code>email</code></td><td>email</td><td><code>"budi@yayasan.ac.id"</code></td><td>Email</td></tr>
        <tr><td><code>email_verified</code></td><td>email</td><td><code>true</code></td><td>Email terverifikasi</td></tr>
        <tr><td><code>username</code></td><td>mdm</td><td><code>"budi"</code></td><td>Username MDM (bisa null)</td></tr>
        <tr><td><code>role</code></td><td>mdm</td><td><code>"superadmin"</code></td><td>Role utama</td></tr>
        <tr><td><code>roles</code></td><td>mdm</td><td><code>["guru"]</code></td><td>Daftar role (bisa null)</td></tr>
        <tr><td><code>unit_id</code></td><td>mdm</td><td><code>3</code></td><td>ID unit pendidikan (bisa null)</td></tr>
        <tr><td><code>is_aktif</code></td><td>mdm</td><td><code>true</code></td><td>Status akun</td></tr>
    </tbody>
</table>
<p>Klaim bernilai <code>null</code> akan dihilangkan dari respons dan dari <code>id_token</code>.</p>
<div class="callout callout-info">
    Klaim di <code>id_token</code> hanya memuat klaim yang tercakup oleh <code>scope</code> yang Anda minta. Jika
    <code>role</code> tidak muncul, pastikan Anda meminta scope <code>mdm</code> (mis.
    <code>scope=openid profile email mdm</code>).
</div>

<h2 id="verifikasi-id-token">Verifikasi ID Token</h2>
<p>Langkah validasi <code>id_token</code> yang wajib dilakukan:</p>
<ol>
    <li>Verifikasi tanda tangan <strong>RS256</strong> memakai kunci publik dari <code>jwks_uri</code>. Jika header JWT tidak punya <code>kid</code>, gunakan satu-satunya kunci pada JWKS (lihat catatan di endpoint JWKS).</li>
    <li>Pastikan <code>iss</code> sama dengan issuer portal.</li>
    <li>Pastikan <code>aud</code> sama dengan <code>client_id</code> aplikasi Anda.</li>
    <li>Pastikan <code>exp</code> belum lewat dan <code>iat</code> wajar.</li>
    <li>Jika Anda mengirim <code>nonce</code>, pastikan nilai <code>nonce</code> di token sama.</li>
</ol>
<p>Contoh aman-menangani-<code>kid</code> dengan <code>firebase/php-jwt</code>:</p>
<div class="code-wrap"><span class="lang">PHP</span><button class="copy">Salin</button>
@verbatim<pre><code>use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\JWK;

$jwks = Cache::remember('sso:jwks', 3600, fn () =&gt; Http::get($base.'/.well-known/jwks.json')-&gt;json());
$keys = JWK::parseKeySet($jwks);

$header = json_decode(base64_decode(strtr(explode('.', $idToken)[0], '-_', '+/')), true);
$key = (! empty($header['kid']) &amp;&amp; isset($keys[$header['kid']])) ? $keys[$header['kid']] : reset($keys);

$claims = (array) JWT::decode($idToken, $key);</code></pre>@endverbatim
</div>
<div class="callout callout-warn">
    <strong>Jangan</strong> mempercayai isi token tanpa verifikasi tanda tangan. Jangan pakai algoritma <code>none</code>.
</div>

<h2 id="integrasi-laravel">Contoh: Laravel</h2>
<p>Contoh memakai <code>league/oauth2-client</code> (lewat Socialite driver generik atau langsung). Berikut versi langsung tanpa Socialite.</p>
<h3>1. Konfigurasi (<code>.env</code>)</h3>
<div class="code-wrap"><span class="lang">env</span><button class="copy">Salin</button>
@verbatim<pre><code>SSO_BASE_URL=https://sso.putraharapan.my.id
SSO_CLIENT_ID=CLIENT_ID_ANDA
SSO_CLIENT_SECRET=CLIENT_SECRET_ANDA
SSO_REDIRECT_URI=https://lms.putraharapan.my.id/auth/callback</code></pre>@endverbatim
</div>
<h3>2. Route</h3>
<div class="code-wrap"><span class="lang">routes/web.php</span><button class="copy">Salin</button>
@verbatim<pre><code>use App\Http\Controllers\SsoController;

Route::get('/auth/redirect', [SsoController::class, 'redirect'])->name('sso.redirect');
Route::get('/auth/callback', [SsoController::class, 'callback'])->name('sso.callback');</code></pre>@endverbatim
</div>
<h3>3. Controller</h3>
<div class="code-wrap"><span class="lang">app/Http/Controllers/SsoController.php</span><button class="copy">Salin</button>
@verbatim<pre><code>&lt;?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SsoController extends Controller
{
    public function redirect()
    {
        $state = Str::random(40);
        request()->session()->put('sso_state', $state);

        $query = http_build_query([
            'response_type' => 'code',
            'client_id' => config('services.sso.client_id'),
            'redirect_uri' => config('services.sso.redirect'),
            'scope' => 'openid profile email mdm',
            'state' => $state,
        ]);

        return redirect(config('services.sso.base').'/oauth/authorize?'.$query);
    }

    public function callback(Request $request)
    {
        abort_if($request->input('state') !== $request->session()->pull('sso_state'), 419, 'State tidak cocok.');
        abort_if($request->input('error'), 403, $request->input('error_description', 'Ditolak.'));

        $token = Http::asForm()->post(config('services.sso.base').'/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => config('services.sso.client_id'),
            'client_secret' => config('services.sso.client_secret'),
            'redirect_uri' => config('services.sso.redirect'),
            'code' => $request->input('code'),
        ])->throw()->json();

        $claims = $this->verifyIdToken($token['id_token']);

        $user = User::updateOrCreate(
            ['sso_sub' => $claims['sub']],
            [
                'name' => $claims['name'] ?? 'Pengguna',
                'email' => $claims['email'] ?? $claims['sub'].'@sso.local',
                'role' => $claims['role'] ?? null,
            ],
        );

        Auth::login($user, true);

        return redirect()->intended('/');
    }

    private function verifyIdToken(string $idToken): array
    {
        // Verifikasi tanda tangan RS256 + klaim wajib. Lihat catatan di bagian "Verifikasi ID Token".
        // Disarankan memakai library seperti firebase/php-jwt.
        return json_decode(base64_decode(strtr(explode('.', $idToken)[1], '-_', '+/')), true);
    }
}</code></pre>@endverbatim
</div>
<div class="callout callout-warn">
    Kode di atas menyederhanakan verifikasi token. Untuk produksi, verifikasi tanda tangan dengan
    <code>firebase/php-jwt</code> + JWKS, dan cek <code>iss</code>, <code>aud</code>, <code>exp</code>, <code>nonce</code>.
</div>
<h3>4. Migrasi kolom identitas</h3>
<div class="code-wrap"><span class="lang">migration</span><button class="copy">Salin</button>
@verbatim<pre><code>Schema::table('users', function ($table) {
    $table-&gt;string('sso_sub')-&gt;nullable()-&gt;unique();
    $table-&gt;string('password')-&gt;nullable()-&gt;change();
});</code></pre>@endverbatim
</div>

<h2 id="integrasi-php">Contoh: PHP Native</h2>
<div class="code-wrap"><span class="lang">PHP</span><button class="copy">Salin</button>
@verbatim<pre><code>&lt;?php
$base = 'https://sso.putraharapan.my.id';

// 1) Redirect ke authorize
// header('Location: '.$base.'/oauth/authorize?'.http_build_query([...]));

// 2) Callback: tukar code
$ch = curl_init($base.'/oauth/token');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER =&gt; true,
    CURLOPT_POST =&gt; true,
    CURLOPT_POSTFIELDS =&gt; http_build_query([
        'grant_type' =&gt; 'authorization_code',
        'client_id' =&gt; 'CLIENT_ID',
        'client_secret' =&gt; 'CLIENT_SECRET',
        'redirect_uri' =&gt; 'https://app.putraharapan.my.id/auth/callback',
        'code' =&gt; $_GET['code'],
    ]),
]);
$response = json_decode(curl_exec($ch), true);

// 3) Ambil profil
$me = curl_init($base.'/oauth/userinfo');
curl_setopt_array($me, [
    CURLOPT_RETURNTRANSFER =&gt; true,
    CURLOPT_HTTPHEADER =&gt; ['Authorization: Bearer '.$response['access_token']],
]);
$user = json_decode(curl_exec($me), true);
// $user['sub'], $user['name'], $user['email'], ...</code></pre>@endverbatim
</div>

<h2 id="integrasi-node">Contoh: Node.js</h2>
<div class="code-wrap"><span class="lang">Node.js (Express)</span><button class="copy">Salin</button>
@verbatim<pre><code>const express = require('express');
const fetch = require('node-fetch');
const app = express();

const SSO = 'https://sso.putraharapan.my.id';
const CLIENT_ID = process.env.SSO_CLIENT_ID;
const CLIENT_SECRET = process.env.SSO_CLIENT_SECRET;
const REDIRECT = 'https://app.putraharapan.my.id/auth/callback';

app.get('/auth/redirect', (req, res) =&gt; {
  const q = new URLSearchParams({
    response_type: 'code',
    client_id: CLIENT_ID,
    redirect_uri: REDIRECT,
    scope: 'openid profile email mdm',
  });
  res.redirect(`${SSO}/oauth/authorize?${q}`);
});

app.get('/auth/callback', async (req, res) =&gt; {
  const body = new URLSearchParams({
    grant_type: 'authorization_code',
    client_id: CLIENT_ID,
    client_secret: CLIENT_SECRET,
    redirect_uri: REDIRECT,
    code: req.query.code,
  });
  const token = await fetch(`${SSO}/oauth/token`, { method: 'POST', body }).then(r =&gt; r.json());

  const user = await fetch(`${SSO}/oauth/userinfo`, {
    headers: { Authorization: `Bearer ${token.access_token}` },
  }).then(r =&gt; r.json());

  // Simpan sesi dengan kunci user.sub
  res.json(user);
});</code></pre>@endverbatim
</div>

<h2 id="sinkronisasi-user">Sinkronisasi User</h2>
<p>Rekomendasi skema di aplikasi Anda:</p>
<ul>
    <li>Simpan kolom <code>sso_sub</code> unik di tabel user. Jadikan <code>sub</code> sebagai kunci (<code>updateOrCreate</code>).</li>
    <li>Jangan menyimpan password dari SSO (tidak ada). Password sudah dikelola Master Data.</li>
    <li>Sinkronkan <code>name</code>, <code>email</code>, <code>role</code>, <code>unit_id</code> setiap login agar selalu terbaru.</li>
    <li>Untuk otorisasi internal aplikasi, petakan <code>role</code>/<code>roles</code> dari MDM ke policy aplikasi Anda.</li>
</ul>

<h2 id="mode-development">Mode Development</h2>
<p>Saat mengembangkan aplikasi di lokal, SSO dan aplikasi biasanya berjalan di dua origin berbeda. Agar cookie sesi
tidak saling menimpa dan issuer tetap cocok, gunakan subdomain <code>*.localhost</code> (dipetakan ke
<code>127.0.0.1</code> otomatis oleh browser):</p>
<table>
    <thead><tr><th>Komponen</th><th>Contoh URL lokal</th></tr></thead>
    <tbody>
        <tr><td>SSO</td><td><code>http://sso.localhost:8000</code></td></tr>
        <tr><td>Aplikasi (Portal)</td><td><code>http://portal.localhost:8001</code></td></tr>
        <tr><td>Redirect URI aplikasi</td><td><code>http://portal.localhost:8001/auth/sso/callback</code></td></tr>
    </tbody>
</table>
<div class="callout callout-info">
    Set <code>APP_URL</code> pada SSO sesuai origin yang dibuka browser (mis. <code>http://sso.localhost:8000</code>),
    karena <code>APP_URL</code> menjadi <code>issuer</code> dan harus sama dengan klaim <code>iss</code>.
</div>
<h3>Bila memakai Docker</h3>
<p>Browser mengakses SSO lewat host, tetapi <strong>container aplikasi</strong> tidak selalu bisa memakai hostname yang
sama. Pisahkan URL publik dan URL internal:</p>
<div class="code-wrap"><span class="lang">.env aplikasi</span><button class="copy">Salin</button>
@verbatim<pre><code># URL publik: dipakai browser + sebagai issuer yang diharapkan
SSO_BASE_URL=http://sso.localhost:8000
# URL server-to-server (token &amp; JWKS) dari dalam container
SSO_INTERNAL_URL=http://host.docker.internal:8000</code></pre>@endverbatim
</div>
<p>Gunakan <code>SSO_INTERNAL_URL</code> untuk memanggil <code>/oauth/token</code> dan <code>/.well-known/jwks.json</code>,
tetapi tetap bandingkan klaim <code>iss</code> dengan <code>SSO_BASE_URL</code>.</p>
<h3>Login bypass (khusus lokal)</h3>
<p>Saat mengerjakan tampilan/admin, Anda bisa melewati SSO hanya di lingkungan lokal:</p>
<ul>
    <li>Buat route <code>/dev-login</code> yang <code>Auth::login()</code> user uji, dan lindungi dengan
    <code>abort_unless(app()-&gt;isLocal(), 404)</code> agar tidak pernah aktif di produksi.</li>
    <li>Jangan pernah mengaktifkan bypass ini ketika <code>APP_ENV</code> bukan <code>local</code>.</li>
</ul>

<h2 id="error">Error &amp; Troubleshooting</h2>
<table>
    <thead><tr><th>Masalah</th><th>Penyebab umum</th><th>Solusi</th></tr></thead>
    <tbody>
        <tr><td><code>invalid_client</code></td><td>client_id salah atau aplikasi nonaktif</td><td>Cek Client ID di panel admin; pastikan aplikasi berstatus Aktif.</td></tr>
        <tr><td><code>redirect_uri</code> tidak cocok</td><td>URL callback berbeda dengan terdaftar</td><td>Samakan <code>{URL_APLIKASI}{{ config('sso.callback_path') }}</code> persis.</td></tr>
        <tr><td><code>invalid_grant</code> pada token</td><td>code kedaluwarsa/sudah dipakai, atau redirect_uri beda</td><td>Tukar code sekali saja, kirim redirect_uri yang sama.</td></tr>
        <tr><td>401 di userinfo</td><td>access_token tidak valid/kedaluwarsa</td><td>Kirim Bearer token yang benar; refresh bila perlu.</td></tr>
        <tr><td>State mismatch</td><td>state tidak disimpan/dicocokkan</td><td>Simpan <code>state</code> di sesi dan bandingkan saat callback.</td></tr>
        <tr><td>Tanda tangan token gagal</td><td>JWKS lama / salah kunci</td><td>Ambil ulang dari <code>jwks_uri</code>. Jika error <code>"kid" empty</code>, pakai satu-satunya kunci (lihat catatan JWKS).</td></tr>
        <tr><td><code>"kid" empty, unable to lookup correct key</code></td><td><code>id_token</code> tidak punya header <code>kid</code></td><td>Jangan lookup by <code>kid</code>; gunakan <code>reset($keys)</code> saat header kosong.</td></tr>
        <tr><td><code>cURL error 28</code> ke <code>/oauth/token</code></td><td>Container aplikasi tidak bisa menjangkau host SSO</td><td>Set <code>SSO_INTERNAL_URL</code> ke <code>http://host.docker.internal:&lt;port&gt;</code> dan tambahkan <code>extra_hosts</code> bila perlu.</td></tr>
        <tr><td><code>unauthorized_client</code></td><td>Grant type tidak diizinkan untuk client</td><td>Gunakan <code>authorization_code</code>; <code>client_credentials</code> tidak aktif untuk client web.</td></tr>
        <tr><td>Login berhasil tapi <code>/admin</code> 403</td><td>Role bukan <code>superadmin</code>/<code>admin</code></td><td>Pastikan akun punya role admin di Master Data dan scope <code>mdm</code> diminta.</td></tr>
        <tr><td>Logout tidak kembali ke aplikasi</td><td><code>post_logout_redirect_uri</code> tidak terdaftar</td><td>Samakan persis dengan <code>redirect_uri</code> terdaftar, atau kosongkan.</td></tr>
    </tbody>
</table>

<h2 id="faq">FAQ</h2>
<h3>Apakah aplikasi perlu terhubung ke Master Data langsung?</h3>
<p>Tidak wajib. Identitas sudah didapat dari SSO. Jika butuh data detail (siswa, guru, dll), aplikasi bisa memanggil API Master Data dengan tokennya sendiri.</p>
<h3>Apakah password disimpan di portal SSO?</h3>
<p>Tidak. Portal meneruskan kredensial ke Master Data dan tidak menyimpan password.</p>
<h3>Bagaimana menambah aplikasi baru?</h3>
<p>Lewat <strong>Panel Admin → Aplikasi → Tambah Aplikasi</strong>. Redirect URI otomatis dibentuk.</p>
<h3>Bagaimana mengubah/merotasi secret?</h3>
<p><strong>Aplikasi → Rotasi Secret</strong>. Secret lama langsung tidak berlaku; perbarui konfigurasi aplikasi.</p>
<h3>Apakah bisa single logout antar aplikasi?</h3>
<p>Bisa, arahkan ke <code>/oauth/logout</code>, dan aplikasi juga menghapus sesi lokalnya.</p>

<hr style="margin:40px 0;border:0;border-top:1px solid var(--line)">
<p style="color:var(--muted);font-size:13px;">
    Spesifikasi mesin (OpenAPI 3.1) tersedia di <a href="{{ route('docs.openapi') }}">/docs/openapi.yaml</a>.
</p>
@endsection
