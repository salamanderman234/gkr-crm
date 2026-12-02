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
        if (!$user || !$user->is_active) {
            return redirect()->route('login');
        }

        $roleCode = $user->role?->code;
        if (!in_array($roleCode, $roles, true)) {
            abort(403, 'Akses ditolak. Peran Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
