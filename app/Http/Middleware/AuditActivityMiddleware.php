<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditActivityMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            auth()->check() &&
            in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true) &&
            !$request->is('logout')
        ) {
            $path = $request->path();
            $modul = explode('/', $path)[1] ?? 'umum';

            $input = $request->except([
                '_token', '_method', 'password', 'password_confirmation',
                'current_password', 'remember',
            ]);

            try {
                AuditLog::create([
                    'user_id' => auth()->id(),
                    'aktivitas' => $request->method(),
                    'modul' => substr($modul, 0, 50),
                    'deskripsi' => 'Aksi pada URL: ' . $path .
                        ' | HTTP: ' . $response->getStatusCode(),
                    'ip_address' => $request->ip(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 5000),
                    'data_sesudah' => $input ?: null,
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $response;
    }
}
