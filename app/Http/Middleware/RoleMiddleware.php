<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $allowed = [];
        foreach ($roles as $r) {
            foreach (explode(',', (string) $r) as $role) {
                $trimmed = trim($role);
                if ($trimmed !== '') {
                    $allowed[] = $trimmed;
                }
            }
        }

        if (! $request->user() || ! in_array($request->user()->role, $allowed, true)) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
