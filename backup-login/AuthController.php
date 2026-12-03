<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::guard('web')->attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang dimasukkan salah.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::guard('web')->user();
        $role = strtolower(trim((string) $user->role));

        Log::info('SIAKAD: Login berhasil', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $role,
            'session_id' => $request->session()->getId(),
        ]);

        $response = match ($role) {
            'admin' => redirect('/admin/dashboard', 302),
            'dosen' => redirect('/dosen/dashboard', 302),
            'mahasiswa' => redirect('/mahasiswa/dashboard', 302),
            default => $this->logoutInvalidRole($request),
        };

        Log::info('SIAKAD: Respons redirect login', [
            'status' => $response->getStatusCode(),
            'location' => $response->headers->get('Location'),
        ]);

        return $response;
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }

    private function logoutInvalidRole(
        Request $request
    ): RedirectResponse {
        Log::warning('SIAKAD: Role tidak dikenali', [
            'user_id' => Auth::id(),
        ]);

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'Role akun tidak dikenali.',
            ]);
    }
}
