<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\MdmClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class LoginController extends Controller
{
    public function __construct(private MdmClient $mdm) {}

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['login']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'login' => __('Terlalu banyak percobaan. Coba lagi dalam :seconds detik.', [
                    'seconds' => RateLimiter::availableIn($throttleKey),
                ]),
            ]);
        }

        try {
            $result = $this->mdm->login($credentials['login'], $credentials['password']);
        } catch (Throwable $e) {
            report($e);

            throw ValidationException::withMessages([
                'login' => __('Gagal menghubungi server Master Data. Coba lagi nanti.'),
            ]);
        }

        if (! $result['ok']) {
            RateLimiter::hit($throttleKey, 60);

            $message = match ($result['status']) {
                401 => __('Email/username atau password salah.'),
                403 => __('Akun Anda berstatus non-aktif. Hubungi administrator.'),
                422 => __('Data login tidak valid.'),
                default => __('Login gagal: :message', ['message' => $result['message'] ?? 'unknown']),
            };

            throw ValidationException::withMessages(['login' => $message]);
        }

        RateLimiter::clear($throttleKey);

        $user = $this->syncUser($result['data']['user']);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $request->session()->put('mdm_token', $result['data']['token']);

        return redirect()->intended(route('home'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        if ($token = $request->session()->get('mdm_token')) {
            try {
                $this->mdm->logout($token);
            } catch (Throwable $e) {
                report($e);
            }
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function syncUser(array $remote): User
    {
        return User::updateOrCreate(
            ['mdm_id' => $remote['id']],
            [
                'name' => $remote['name'],
                'username' => $remote['username'] ?? null,
                'email' => $remote['email'],
                'role' => $remote['role'] ?? null,
                'roles' => $remote['roles'] ?? null,
                'unit_id' => $remote['unit_id'] ?? null,
                'is_aktif' => $remote['is_aktif'] ?? true,
                'attributes' => $remote,
                'last_synced_at' => now(),
            ],
        );
    }
}
