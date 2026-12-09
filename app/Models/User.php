<?php

namespace App\Models;

use Admin9\OidcServer\Concerns\HasOidcClaims;
use Admin9\OidcServer\Contracts\OidcUserInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;

#[Fillable([
    'mdm_id', 'name', 'username', 'email', 'role', 'roles', 'unit_id', 'is_aktif', 'attributes', 'last_synced_at',
])]
#[Hidden(['remember_token', 'attributes'])]
class User extends Authenticatable implements OidcUserInterface
{
    use HasApiTokens, HasOidcClaims;

    protected function casts(): array
    {
        return [
            'roles' => 'array',
            'attributes' => 'array',
            'is_aktif' => 'boolean',
            'last_synced_at' => 'datetime',
        ];
    }

    public function getOidcSubject(): string
    {
        return (string) $this->mdm_id;
    }

    protected function resolveOidcClaim(string $claim): mixed
    {
        return match ($claim) {
            'sub' => $this->getOidcSubject(),
            'name' => $this->name,
            'nickname' => $this->name,
            'email' => $this->email,
            'email_verified' => true,
            'username' => $this->username,
            'role' => $this->role,
            'roles' => $this->roles,
            'unit_id' => $this->unit_id,
            'is_aktif' => $this->is_aktif,
            'updated_at' => $this->updated_at?->timestamp,
            default => null,
        };
    }
}
