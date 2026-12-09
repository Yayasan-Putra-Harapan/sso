<?php

namespace App\Services;

use App\Models\App;
use Illuminate\Support\Str;
use Laravel\Passport\ClientRepository;

class SsoApps
{
    public function __construct(private ClientRepository $clients) {}

    public function syncFromConfig(): void
    {
        $order = 0;

        foreach (config('sso.apps', []) as $key => $cfg) {
            $app = App::firstOrNew(['key' => $key]);

            $app->fill([
                'name' => $cfg['name'],
                'description' => $cfg['description'] ?? null,
                'url' => $cfg['url'],
                'callback_path' => $cfg['callback_path'] ?? null,
                'logo' => $app->logo ?? ($cfg['logo'] ?? null),
                'sort_order' => $order++,
            ]);

            if (! $app->exists) {
                $app->is_active = true;
            }

            $app->save();
            $app->refresh();

            $this->ensureClient($app);
        }
    }

    public function create(array $data): array
    {
        $app = App::create($this->attributes($data));
        $app->refresh();
        $secret = $this->createClient($app);

        return [$app, $secret];
    }

    public function update(App $app, array $data): void
    {
        $app->update($this->attributes($data, $app));
        $this->ensureClient($app);
    }

    public function setActive(App $app, bool $active): void
    {
        $app->update(['is_active' => $active]);

        if ($client = $app->client) {
            $client->revoked = ! $active;
            $client->save();
        }
    }

    public function rotateSecret(App $app): string
    {
        $client = $app->client;
        abort_if(! $client, 409, 'Client OAuth tidak ditemukan.');

        $client->secret = $secret = Str::random(40);
        $client->save();

        return $secret;
    }

    public function delete(App $app): void
    {
        $app->client?->delete();
        $app->delete();
    }

    protected function attributes(array $data, ?App $app = null): array
    {
        $callbackPath = array_key_exists('callback_path', $data)
            ? (filled($data['callback_path']) ? '/'.ltrim(trim((string) $data['callback_path']), '/') : null)
            : $app?->callback_path;

        return [
            'key' => $app?->key ?? Str::slug(($data['key'] ?? null) ?: $data['name']),
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'url' => rtrim($data['url'], '/'),
            'callback_path' => $callbackPath,
            'logo' => $data['logo'] ?? $app?->logo,
            'is_active' => (bool) ($data['is_active'] ?? false),
            'sort_order' => (int) ($data['sort_order'] ?? $app?->sort_order ?? 0),
        ];
    }

    protected function ensureClient(App $app): void
    {
        if (! $app->client) {
            $this->createClient($app);

            return;
        }

        $client = $app->client;
        $client->name = $app->name;
        $client->redirect_uris = [$app->redirectUri()];
        $client->revoked = ! $app->is_active;
        $client->save();
    }

    protected function createClient(App $app): string
    {
        $client = $this->clients->createAuthorizationCodeGrantClient(
            $app->name,
            [$app->redirectUri()],
            confidential: true,
        );

        $client->update(['revoked' => ! $app->is_active]);
        $app->forceFill(['client_id' => $client->id])->save();

        return $client->plainSecret;
    }
}
