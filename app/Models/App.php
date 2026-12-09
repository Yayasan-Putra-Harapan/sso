<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Passport\Client;
use Laravel\Passport\Passport;

class App extends Model
{
    protected $fillable = [
        'key', 'name', 'description', 'url', 'callback_path', 'logo', 'client_id', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function client(): BelongsTo
    {
        $model = Passport::client();

        return $this->belongsTo($model::class, 'client_id');
    }

    public function redirectUri(): string
    {
        return rtrim($this->url, '/').($this->callback_path ?: config('sso.callback_path'));
    }

    public function logoUrl(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        if (Str::startsWith($this->logo, ['http://', 'https://'])) {
            return $this->logo;
        }

        if (Str::startsWith($this->logo, 'img/')) {
            return asset($this->logo);
        }

        return Storage::disk('public')->url($this->logo);
    }

    public function initial(): string
    {
        return Str::upper(Str::substr($this->name, 0, 1));
    }
}
