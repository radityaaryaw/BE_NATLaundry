<?php

namespace App\Http\Middleware;

use App\Exceptions\ApiException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pemakaian: ->middleware('role:admin') atau 'role:admin,pelanggan'
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $pengguna = $request->user();

        if (! $pengguna || ! in_array($pengguna->role, $roles, true)) {
            throw new ApiException('Anda tidak memiliki akses ke sumber daya ini.', 403);
        }

        return $next($request);
    }
}
