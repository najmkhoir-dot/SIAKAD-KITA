<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Frs;
use Illuminate\Http\Request;

class FrsDosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->firstOrFail();

        $frs = Frs::with([
            'mahasiswa',
            'periodeAkademik',
            'frsDetail.jadwal.mataKuliah',
            'frsDetail.jadwal.ruang',
        ])
            ->whereHas('mahasiswa', function ($query) use ($dosen) {
                $query->where('dosen_wali_id', $dosen->id);
            })
            ->orderByRaw("FIELD(status, 'menunggu', 'ditolak', 'disetujui', 'draft')")
            ->latest()
            ->get();

        return view('dosen.frs.index', compact('dosen', 'frs'));
    }

    public function setujui($id)
    {
        $dosen = Dosen::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->firstOrFail();

        $frs = Frs::whereHas('mahasiswa', function ($query) use ($dosen) {
            $query->where('dosen_wali_id', $dosen->id);
        })->findOrFail($id);

        if ($frs->status !== 'menunggu') {
            return back()->with('error', 'FRS ini tidak sedang menunggu persetujuan.');
        }

        $frs->update([
            'status' => 'disetujui',
            'disetujui_oleh' => $dosen->id,
            'tanggal_persetujuan' => now(),
            'catatan_penolakan' => null,
        ]);

        return back()->with('success', 'FRS berhasil disetujui.');
    }

    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan_penolakan' => ['required', 'string', 'max:1000'],
        ]);

        $dosen = Dosen::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->firstOrFail();

        $frs = Frs::whereHas('mahasiswa', function ($query) use ($dosen) {
            $query->where('dosen_wali_id', $dosen->id);
        })->findOrFail($id);

        if ($frs->status !== 'menunggu') {
            return back()->with('error', 'FRS ini tidak sedang menunggu persetujuan.');
        }

        $frs->update([
            'status' => 'ditolak',
            'disetujui_oleh' => $dosen->id,
            'tanggal_persetujuan' => now(),
            'catatan_penolakan' => $request->catatan_penolakan,
        ]);

        return back()->with('success', 'FRS berhasil ditolak.');
    }
}
