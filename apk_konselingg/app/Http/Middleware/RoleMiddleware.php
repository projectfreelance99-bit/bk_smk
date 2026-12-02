<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {

        if (! Auth::check()) {

            return redirect('/login');

        }
        $role = Auth::user()->role;

        if (! in_array($role, $roles, true)) {

            abort(403, 'Anda tidak memiliki akses');

        }

        return $next($request);

    }
}
