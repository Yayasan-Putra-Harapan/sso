<?php

namespace App\Models;

use Admin9\OidcServer\Models\OidcClient;
use Illuminate\Contracts\Auth\Authenticatable;

class SsoClient extends OidcClient
{
    /**
     * Skip the OAuth/OIDC consent prompt for active first-party Yayasan apps.
     *
     * @param  \Laravel\Passport\Scope[]  $scopes
     */
    public function skipsAuthorization(Authenticatable $user, array $scopes): bool
    {
        return App::query()
            ->where('client_id', $this->getKey())
            ->where('is_active', true)
            ->exists();
    }
}
