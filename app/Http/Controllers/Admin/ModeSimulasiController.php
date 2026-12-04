<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class ModeSimulasiController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::where('status', 'aktif')
            ->whereHas('user', fn ($q) => $q->where('role', 'mahasiswa'))
            ->orderBy('nama_lengkap')
            ->get();

        $dosen = Dosen::where('status', 'aktif')
            ->whereHas('user', fn ($q) => $q->where('role', 'dosen'))
            ->orderBy('nama_lengkap')
            ->get();

        return view('admin.mode-simulasi.index', compact('mahasiswa', 'dosen'));
    }

    public function activate(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', 'in:mahasiswa,dosen'],
            'profile_id' => ['required', 'integer'],
        ]);

        if ($data['role'] === 'mahasiswa') {
            $profile = Mahasiswa::whereKey($data['profile_id'])
                ->where('status', 'aktif')
                ->whereHas('user', fn ($q) => $q->where('role', 'mahasiswa'))
                ->firstOrFail();
        } else {
            $profile = Dosen::whereKey($data['profile_id'])
                ->where('status', 'aktif')
                ->whereHas('user', fn ($q) => $q->where('role', 'dosen'))
                ->firstOrFail();
        }

        $request->session()->put([
            'admin_simulation_role' => $data['role'],
            'admin_simulation_profile_id' => $profile->id,
        ]);

        return redirect()->route($data['role'] . '.dashboard')
            ->with('success', 'Mode simulasi ' . ucfirst($data['role']) . ' berhasil diaktifkan.');
    }

    public function exit(Request $request)
    {
        $request->session()->forget([
            'admin_simulation_role',
            'admin_simulation_profile_id',
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Berhasil kembali ke Dashboard Admin.');
    }
}
