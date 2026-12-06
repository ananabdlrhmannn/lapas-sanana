<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (! $user || ! $user->is_active) {
            auth()->logout();

            return redirect()->route('login');
        }
        abort_unless($user->hasRole(...$roles), 403, 'Anda tidak memiliki akses ke menu ini.');

        return $next($request);
    }
}
