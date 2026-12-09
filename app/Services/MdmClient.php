<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class MdmClient
{
    public function login(string $login, string $password): array
    {
        $response = $this->client()->post('/auth/login', [
            'login' => $login,
            'password' => $password,
            'device_name' => config('mdm.device_name'),
        ]);

        return [
            'ok' => $response->successful(),
            'status' => $response->status(),
            'message' => $response->json('message'),
            'data' => $response->json('data', []),
        ];
    }

    public function logout(string $token): bool
    {
        return $this->client($token)->post('/auth/logout')->successful();
    }

    protected function client(?string $token = null): PendingRequest
    {
        $baseUrl = rtrim(config('mdm.internal_url') ?: config('mdm.base_url'), '/');

        return Http::baseUrl($baseUrl.config('mdm.api_prefix'))
            ->acceptJson()
            ->timeout(config('mdm.timeout'))
            ->when($token, fn (PendingRequest $http) => $http->withToken($token));
    }
}
