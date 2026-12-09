<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public const ROLES = ['superadmin', 'admin'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user && in_array($user->role, self::ROLES, true), 403, 'Hanya administrator yang dapat mengakses.');

        return $next($request);
    }
}
