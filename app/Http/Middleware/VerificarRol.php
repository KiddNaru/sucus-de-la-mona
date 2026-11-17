<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$rolesPermitidos
    ): Response {
        $usuario = Auth::user();

        if (!$usuario) {
            abort(401);
        }

        $nombreRol = $usuario->rol?->nombre;

        if (!in_array($nombreRol, $rolesPermitidos, true)) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}
