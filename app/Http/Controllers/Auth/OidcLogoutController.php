<?php

namespace App\Http\Controllers\Auth;

use Admin9\OidcServer\Http\Controllers\OidcController;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OidcLogoutController extends OidcController
{
    public function logout(Request $request): Response
    {
        if ($request->isMethod('HEAD')) {
            return response('', 200);
        }

        $parameters = $this->logoutParameters($request);
        if ($parameters === null) {
            return response()->json(['error' => 'invalid_request'], 400);
        }

        [$client] = $this->logoutClient($parameters);
        $redirect = $this->logoutRedirect($parameters['post_logout_redirect_uri'], $client);
        if (($parameters['id_token_hint'] !== null || $parameters['client_id'] !== null) && ! $client) {
            $redirect = null;
        }

        return $this->finishLogout($request, $client, $redirect, $parameters['state']);
    }
}
