<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si el usuario está autenticado pero no está activo, redirigir a la página de activación
        if (auth()->check() && !auth()->user()->is_active) {
            if ($request->route()->getName() !== 'verify.show' && $request->route()->getName() !== 'verify.store' && $request->route()->getName() !== 'logout') {
                return redirect(route('verify.show'))->with('warning', 'Debes activar tu cuenta para acceder. Ingresa el código proporcionado por el administrador.');
            }
        }

        return $next($request);
    }
}
