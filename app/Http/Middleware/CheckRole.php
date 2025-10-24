<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Handle an incoming request.
     * usage: ->middleware('role:admin')
     */
    public function handle(Request $request, Closure $next, $role)
    {
        $user = $request->user();
        if (! $user || ! $user->hasRole($role)) {
            abort(403, 'Acceso denegado');
        }
        return $next($request);
    }
}
