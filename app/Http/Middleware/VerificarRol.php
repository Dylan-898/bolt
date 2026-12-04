<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        abort_unless($request->user()?->tieneRol(...$roles), 403, 'No tiene permiso para esta función.');

        return $next($request);
    }
}
