<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * T-06 (HU-03): control de acceso por rol en el servidor.
 * Uso en rutas: ->middleware('rol:administrador')
 */
class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! in_array($usuario->rol, $roles, true)) {
            return redirect()->route('inicio')
                ->with('error', 'No tiene permiso para entrar a esa página.');
        }

        return $next($request);
    }
}
