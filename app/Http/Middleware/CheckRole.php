<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        $userRole = $user->rol->nombre_rol ?? '';

        // Check if user has any of the specified roles
        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        abort(403, 'Acceso denegado. No tienes permisos para acceder a esta sección.');
    }
}
