<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $allowed = collect($roles)
            ->flatMap(fn(string $role) => explode(',', $role))
            ->map(fn(string $role) => strtolower(trim($role)))
            ->filter()
            ->all();

        $currentRole = strtolower(trim((string) $user?->role));

        abort_unless($user && in_array($currentRole, $allowed, true), 403, 'ليس لديك صلاحية الوصول لهذه الصفحة.');

        return $next($request);
    }
}
