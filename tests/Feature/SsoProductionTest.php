<?php

namespace Tests\Feature;

use App\Models\App;
use App\Models\SsoClient;
use App\Models\User;
use App\Services\MdmClient;
use App\Services\SsoApps;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Passport\Passport;
use Tests\TestCase;

class SsoProductionTest extends TestCase
{
    use RefreshDatabase;

    public function test_oidc_discovery_jwks_and_docs_endpoints_are_accessible(): void
    {
        $this->configureEphemeralPassportKeys();

        $this->get('/docs')->assertOk();
        $this->get('/docs/openapi.yaml')->assertOk();

        $discovery = $this->getJson('/.well-known/openid-configuration');
        $discovery->assertOk()
            ->assertJsonPath('issuer', 'http://localhost')
            ->assertJsonStructure([
                'issuer',
                'authorization_endpoint',
                'token_endpoint',
                'userinfo_endpoint',
                'jwks_uri',
                'end_session_endpoint',
            ]);

        $this->getJson('/.well-known/jwks.json')
            ->assertOk()
            ->assertJsonCount(1, 'keys');
    }

    public function test_trusted_proxies_respect_https_forwarded_headers(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'sso.putraharapan.my.id',
        ])->get('/login');

        $response->assertOk();
        $this->assertTrue(request()->isSecure());
    }

    public function test_mdm_client_uses_internal_url_while_login_view_uses_public_url(): void
    {
        config([
            'mdm.base_url' => 'https://mdm.putraharapan.my.id',
            'mdm.internal_url' => 'http://app_master_data',
        ]);

        Http::fake([
            'http://app_master_data/api/v1/auth/login' => Http::response([
                'status' => 'success',
                'data' => [
                    'token' => 'test-token',
                    'user' => ['id' => 1, 'name' => 'Admin', 'email' => 'admin@yayasan.ac.id'],
                ],
            ], 200),
        ]);

        $result = app(MdmClient::class)->login('admin@yayasan.ac.id', 'secret');

        $this->assertTrue($result['ok']);
        Http::assertSent(fn ($request) => $request->url() === 'http://app_master_data/api/v1/auth/login');

        $this->get('/login')
            ->assertOk()
            ->assertSee('https://mdm.putraharapan.my.id/forgot-password', false)
            ->assertDontSee('http://app_master_data', false);
    }

    public function test_sso_clients_sync_and_skip_consent_only_for_active_internal_apps(): void
    {
        $this->artisan('sso:clients')->assertSuccessful();

        $finance = App::where('key', 'finance')->firstOrFail();
        $this->assertSame('https://finance.putraharapan.my.id', $finance->url);
        $this->assertSame('https://finance.putraharapan.my.id/auth/callback', $finance->redirectUri());
        $this->assertInstanceOf(SsoClient::class, Passport::client());
        $this->assertInstanceOf(SsoClient::class, $finance->client);

        $user = $this->createUser();

        $this->assertTrue($finance->client->skipsAuthorization($user, []));

        app(SsoApps::class)->setActive($finance, false);
        $finance->refresh();
        $this->assertFalse($finance->client->skipsAuthorization($user, []));

        $externalClient = Passport::client()->create([
            'name' => 'External Client',
            'redirect_uris' => ['https://external.example.com/callback'],
            'grant_types' => ['authorization_code'],
            'revoked' => false,
        ]);

        $this->assertFalse($externalClient->skipsAuthorization($user, []));
    }

    public function test_oauth_authorize_auto_approves_active_internal_app_without_consent_screen(): void
    {
        $this->configureEphemeralPassportKeys();

        $this->artisan('sso:clients')->assertSuccessful();
        $finance = App::where('key', 'finance')->firstOrFail();
        $user = $this->createUser();

        $query = http_build_query([
            'response_type' => 'code',
            'client_id' => $finance->client_id,
            'redirect_uri' => $finance->redirectUri(),
            'scope' => 'openid profile email mdm',
            'state' => 'state-123',
            'nonce' => 'nonce-123',
        ]);

        $response = $this->actingAs($user)->get('/oauth/authorize?'.$query);

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringStartsWith('https://finance.putraharapan.my.id/auth/callback?', $location);
        $this->assertStringContainsString('code=', $location);
        $this->assertStringContainsString('state=state-123', $location);
    }

    public function test_rotated_client_secret_exchanges_code_for_tokens_and_logout_skips_confirmation(): void
    {
        $this->configureEphemeralPassportKeys();

        $this->artisan('sso:clients')->assertSuccessful();
        $mdm = App::where('key', 'mdm')->firstOrFail();
        $secret = app(SsoApps::class)->rotateSecret($mdm);
        $user = $this->createUser('superadmin');

        $query = http_build_query([
            'response_type' => 'code',
            'client_id' => $mdm->client_id,
            'redirect_uri' => $mdm->redirectUri(),
            'scope' => 'openid profile email mdm',
            'state' => 'state-456',
            'nonce' => 'nonce-456',
        ]);

        $authResponse = $this->actingAs($user)->get('/oauth/authorize?'.$query);
        $authResponse->assertRedirect();

        parse_str((string) parse_url((string) $authResponse->headers->get('Location'), PHP_URL_QUERY), $callbackParams);
        $this->assertNotEmpty($callbackParams['code'] ?? null);

        $tokenResponse = $this->post('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $mdm->client_id,
            'client_secret' => $secret,
            'redirect_uri' => $mdm->redirectUri(),
            'code' => $callbackParams['code'],
        ]);

        $tokenResponse->assertOk()->assertJsonStructure(['access_token', 'id_token']);

        $logoutResponse = $this->actingAs($user)->get('/oauth/logout?'.http_build_query([
            'client_id' => $mdm->client_id,
            'post_logout_redirect_uri' => $mdm->redirectUri(),
        ]));

        $logoutResponse->assertRedirect($mdm->redirectUri());
        $this->assertGuest();
    }

    public function test_config_routes_and_views_are_cacheable_for_production_optimize(): void
    {
        try {
            $this->artisan('config:cache')->assertSuccessful();
            $this->artisan('route:cache')->assertSuccessful();
            $this->artisan('view:cache')->assertSuccessful();
        } finally {
            $this->artisan('config:clear');
            $this->artisan('route:clear');
            $this->artisan('view:clear');
        }
    }

    public function test_admin_can_save_custom_callback_path_for_app(): void
    {
        $admin = $this->createUser('superadmin');

        $response = $this->actingAs($admin)->post('/admin/apps', [
            'name' => 'Portal Uji',
            'key' => 'portal-uji',
            'url' => 'https://portal.putraharapan.my.id',
            'callback_path' => '/auth/sso/callback',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.apps.index'));
        $app = App::where('key', 'portal-uji')->firstOrFail();
        $this->assertSame('/auth/sso/callback', $app->callback_path);
        $this->assertSame('https://portal.putraharapan.my.id/auth/sso/callback', $app->redirectUri());
    }

    private function createUser(string $role = 'operator'): User
    {
        return User::create([
            'mdm_id' => random_int(100, 999999),
            'name' => 'Pengguna Uji',
            'username' => 'uji'.random_int(10, 999),
            'email' => 'uji'.random_int(100, 999999).'@yayasan.ac.id',
            'role' => $role,
            'roles' => [$role],
            'unit_id' => 1,
            'is_aktif' => true,
        ]);
    }

    private function configureEphemeralPassportKeys(): void
    {
        $key = \phpseclib4\Crypt\RSA::createKey(2048);

        config([
            'passport.private_key' => (string) $key,
            'passport.public_key' => (string) $key->getPublicKey(),
        ]);
    }
}
