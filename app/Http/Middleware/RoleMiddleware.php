<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!empty($roles) && !$user->hasRole($roles)) {
            abort(403, 'Akses ditolak: Role Anda (' . $user->roleLabel() . ') tidak memiliki izin untuk aksi ini.');
        }

        return $next($request);
    }
}
