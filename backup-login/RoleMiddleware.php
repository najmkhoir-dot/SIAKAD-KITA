<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        Log::info('SIAKAD: Pemeriksaan akses role', [
            'url' => $request->path(),
            'session_id' => $request->session()->getId(),
            'cookie_session' => $request->cookie(config('session.cookie')),
            'user_id' => $user?->id,
            'role' => $user?->role,
        ]);

        if (!$user) {
            return redirect()->route('login');
        }

        $userRole = strtolower(trim((string) $user->role));

        $allowedRoles = array_map(
            fn ($role) => strtolower(trim($role)),
            $roles
        );

        if (!in_array($userRole, $allowedRoles, true)) {
            abort(403, 'Kamu tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
