<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Services\SsoApps;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AppController extends Controller
{
    public function __construct(private SsoApps $sso) {}

    public function index(): View
    {
        $apps = App::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.apps.index', compact('apps'));
    }

    public function create(): View
    {
        return view('admin.apps.form', ['app' => new App(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['logo'] = $this->storeLogo($request);

        [$app, $secret] = $this->sso->create($data);

        return redirect()->route('admin.apps.index')
            ->with('status', "Aplikasi \"{$app->name}\" dibuat.")
            ->with('new_client', ['id' => $app->client_id, 'secret' => $secret]);
    }

    public function edit(App $app): View
    {
        return view('admin.apps.form', compact('app'));
    }

    public function update(Request $request, App $app): RedirectResponse
    {
        $data = $this->validated($request, $app);

        if ($logo = $this->storeLogo($request)) {
            $this->deleteLogo($app);
            $data['logo'] = $logo;
        }

        $this->sso->update($app, $data);

        return redirect()->route('admin.apps.index')->with('status', "Aplikasi \"{$app->name}\" diperbarui.");
    }

    public function destroy(App $app): RedirectResponse
    {
        $this->deleteLogo($app);
        $this->sso->delete($app);

        return redirect()->route('admin.apps.index')->with('status', 'Aplikasi dihapus.');
    }

    public function toggle(App $app): RedirectResponse
    {
        $this->sso->setActive($app, ! $app->is_active);

        $state = $app->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.apps.index')->with('status', "Aplikasi \"{$app->name}\" {$state}.");
    }

    public function rotateSecret(App $app): RedirectResponse
    {
        $secret = $this->sso->rotateSecret($app);

        return redirect()->route('admin.apps.index')
            ->with('status', "Client secret \"{$app->name}\" diperbarui. Salin sekarang.")
            ->with('new_client', ['id' => $app->client_id, 'secret' => $secret]);
    }

    protected function validated(Request $request, ?App $app = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'key' => ['nullable', 'string', 'alpha_dash', 'max:50', 'unique:apps,key'.($app ? ','.$app->id : '')],
            'url' => ['required', 'url', 'max:255'],
            'callback_path' => ['nullable', 'string', 'max:255', 'regex:/^\/[^\s]*$/'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);
    }

    protected function storeLogo(Request $request): ?string
    {
        return $request->hasFile('logo') ? $request->file('logo')->store('logos', 'public') : null;
    }

    protected function deleteLogo(App $app): void
    {
        if ($app->logo && ! str_starts_with($app->logo, 'img/') && Storage::disk('public')->exists($app->logo)) {
            Storage::disk('public')->delete($app->logo);
        }
    }
}
