<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Cierra la sesión de una cuenta desactivada mientras estaba conectada. */
class UsuarioActivo
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && $request->user()->estado !== 'activo') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'La cuenta está inactiva.']);
        }

        return $next($request);
    }
}
