<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\View\View;

class DocsController extends Controller
{
    public function index(): View
    {
        return view('docs.index', [
            'issuer' => rtrim(config('app.url'), '/'),
            'nav' => [
                'Memulai' => [
                    'pendahuluan' => 'Pendahuluan',
                    'arsitektur' => 'Arsitektur & Alur',
                    'mendaftarkan-aplikasi' => 'Mendaftarkan Aplikasi',
                ],
                'Protokol OIDC' => [
                    'discovery' => 'Discovery & Base URL',
                    'alur-authorization-code' => 'Alur Authorization Code',
                    'endpoint-authorize' => 'Authorize',
                    'endpoint-token' => 'Token',
                    'endpoint-userinfo' => 'UserInfo',
                    'endpoint-jwks' => 'JWKS',
                    'endpoint-logout' => 'Logout',
                    'klaim' => 'Klaim (Claims)',
                    'verifikasi-id-token' => 'Verifikasi ID Token',
                ],
                'Implementasi' => [
                    'integrasi-laravel' => 'Contoh: Laravel',
                    'integrasi-php' => 'Contoh: PHP Native',
                    'integrasi-node' => 'Contoh: Node.js',
                    'sinkronisasi-user' => 'Sinkronisasi User',
                    'mode-development' => 'Mode Development',
                ],
                'Referensi' => [
                    'error' => 'Error & Troubleshooting',
                    'faq' => 'FAQ',
                ],
            ],
        ]);
    }

    public function openapi(): BinaryFileResponse
    {
        return response()->file(resource_path('docs/openapi.yaml'), [
            'Content-Type' => 'application/yaml',
        ]);
    }
}
