<?php

namespace App\Http\Middleware;

use App\Support\SimulationContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        if (!SimulationContext::allows($roles)) {
            abort(403, 'Kamu tidak memiliki hak akses.');
        }

        return $next($request);
    }
}
