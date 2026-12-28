<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\PengajuanBimbingan;
use App\Support\SimulationContext;
use Illuminate\Http\Request;

class BimbinganController extends Controller
{
    public function index()
    {
        $dosen = SimulationContext::dosen();

        $pengajuan = PengajuanBimbingan::with('mahasiswa')
            ->where('dosen_id', $dosen->id)
            ->latest()
            ->paginate(15);

        return view('dosen.bimbingan.index', compact('dosen', 'pengajuan'));
    }

    public function update(Request $request, PengajuanBimbingan $bimbingan)
    {
        $dosen = SimulationContext::dosen();

        abort_unless($bimbingan->dosen_id === $dosen->id, 403);

        $data = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak,selesai'],
            'tanggal_bimbingan' => ['nullable', 'date', 'required_if:status,disetujui'],
            'jam_mulai' => ['nullable', 'date_format:H:i', 'required_if:status,disetujui'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'required_if:status,disetujui', 'after:jam_mulai'],
            'catatan_dosen' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($bimbingan->status !== 'menunggu' && $data['status'] !== 'selesai') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $bimbingan->update([
            'status' => $data['status'],
            'tanggal_bimbingan' => $data['tanggal_bimbingan'] ?? null,
            'jam_mulai' => $data['jam_mulai'] ?? null,
            'jam_selesai' => $data['jam_selesai'] ?? null,
            'catatan_dosen' => $data['catatan_dosen'] ?? null,
        ]);

        return back()->with('success', 'Status bimbingan berhasil diperbarui.');
    }
}
