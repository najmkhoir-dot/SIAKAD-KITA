<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PengajuanBimbingan;
use App\Support\SimulationContext;
use Illuminate\Http\Request;

class BimbinganController extends Controller
{
    public function index()
    {
        $mahasiswa = SimulationContext::mahasiswa();

        $pengajuan = PengajuanBimbingan::with('dosen')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->paginate(10);

        return view('mahasiswa.bimbingan.index', compact('mahasiswa', 'pengajuan'));
    }

    public function store(Request $request)
    {
        $mahasiswa = SimulationContext::mahasiswa();

        if (!$mahasiswa->dosen_wali_id) {
            return back()->with('error', 'Anda belum memiliki dosen wali. Hubungi admin akademik.');
        }

        $data = $request->validate([
            'topik' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'tanggal_usulan' => ['nullable', 'date', 'after_or_equal:today'],
            'jam_usulan' => ['nullable', 'date_format:H:i'],
        ]);

        PengajuanBimbingan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $mahasiswa->dosen_wali_id,
            'topik' => $data['topik'],
            'keterangan' => $data['keterangan'] ?? null,
            'tanggal_usulan' => $data['tanggal_usulan'] ?? null,
            'jam_usulan' => $data['jam_usulan'] ?? null,
            'status' => 'menunggu',
        ]);

        return back()->with('success', 'Pengajuan bimbingan berhasil dikirim kepada dosen wali.');
    }

    public function cancel(PengajuanBimbingan $bimbingan)
    {
        $mahasiswa = SimulationContext::mahasiswa();

        abort_unless($bimbingan->mahasiswa_id === $mahasiswa->id, 403);

        if ($bimbingan->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak dapat dibatalkan.');
        }

        $bimbingan->delete();

        return back()->with('success', 'Pengajuan bimbingan berhasil dibatalkan.');
    }
}
