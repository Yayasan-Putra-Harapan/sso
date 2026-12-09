<?php

namespace App\Console\Commands;

use App\Models\App;
use App\Services\SsoApps;
use Illuminate\Console\Command;

class SetupSsoClients extends Command
{
    protected $signature = 'sso:clients {--recreate : Hapus lalu buat ulang semua aplikasi & client (secret lama tidak berlaku)}';

    protected $description = 'Sinkronkan daftar aplikasi dari config dan pastikan OAuth client-nya ada';

    public function handle(SsoApps $sso): int
    {
        if ($this->option('recreate')) {
            App::all()->each(function (App $app): void {
                $sso->delete($app);
            });
        }

        $before = App::query()->pluck('client_id')->filter()->all();
        $sso->syncFromConfig();
        $after = App::orderBy('sort_order')->get();

        $newlyCreated = $after->filter(fn (App $app) => $app->client_id && ! in_array($app->client_id, $before, true));

        if (! $this->option('recreate') && $newlyCreated->isEmpty()) {
            $this->info("{$after->count()} aplikasi tersinkron.");

            return self::SUCCESS;
        }

        $rows = $after->map(fn (App $app) => [
            $app->key,
            $app->name,
            $app->client_id ?? '—',
            $newlyCreated->contains($app) ? 'baru dibuat' : 'sudah ada',
        ])->all();

        $this->table(['Key', 'Aplikasi', 'Client ID', 'Catatan'], $rows);

        return self::SUCCESS;
    }
}
