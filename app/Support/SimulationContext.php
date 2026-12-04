<?php

namespace App\Support;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;

class SimulationContext
{
    public static function isAdmin(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    public static function role(): string
    {
        if (self::isAdmin() && in_array(session('admin_simulation_role'), ['mahasiswa', 'dosen'], true)) {
            return session('admin_simulation_role');
        }

        return strtolower(trim((string) (Auth::user()->role ?? '')));
    }

    public static function mahasiswa(): Mahasiswa
    {
        if (self::isAdmin() && session('admin_simulation_role') === 'mahasiswa') {
            return Mahasiswa::whereKey(session('admin_simulation_profile_id'))
                ->where('status', 'aktif')
                ->whereHas('user', fn ($q) => $q->where('role', 'mahasiswa'))
                ->firstOrFail();
        }

        abort_unless(self::role() === 'mahasiswa', 403);

        return Mahasiswa::where('user_id', Auth::id())
            ->where('status', 'aktif')
            ->firstOrFail();
    }

    public static function dosen(): Dosen
    {
        if (self::isAdmin() && session('admin_simulation_role') === 'dosen') {
            return Dosen::whereKey(session('admin_simulation_profile_id'))
                ->where('status', 'aktif')
                ->whereHas('user', fn ($q) => $q->where('role', 'dosen'))
                ->firstOrFail();
        }

        abort_unless(self::role() === 'dosen', 403);

        return Dosen::where('user_id', Auth::id())
            ->where('status', 'aktif')
            ->firstOrFail();
    }

    public static function userId(): int
    {
        if (self::isAdmin() && session('admin_simulation_role') === 'mahasiswa') {
            return (int) self::mahasiswa()->user_id;
        }

        if (self::isAdmin() && session('admin_simulation_role') === 'dosen') {
            return (int) self::dosen()->user_id;
        }

        return (int) Auth::id();
    }

    public static function allows(array $roles): bool
    {
        $roles = array_map(fn ($role) => strtolower(trim($role)), $roles);

        // Admin tetap dapat membuka seluruh route admin.
        if (self::isAdmin() && in_array('admin', $roles, true)) {
            return true;
        }

        if (self::isAdmin()) {
            if (!in_array(self::role(), $roles, true)) {
                return false;
            }

            try {
                if (self::role() === 'mahasiswa') {
                    self::mahasiswa();
                } elseif (self::role() === 'dosen') {
                    self::dosen();
                } else {
                    return false;
                }

                return true;
            } catch (\Throwable $e) {
                return false;
            }
        }

        return in_array(self::role(), $roles, true);
    }
}
