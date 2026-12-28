<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KelasPengganti;
use Illuminate\Http\Request;

class KelasPenggantiController extends Controller
{
    public function index()
    {
        $pengajuan = KelasPengganti::with([
            'jadwal.mataKuliah',
            'dosen',
            'ruang',
        ])->latest()->paginate(20);

        return view('admin.kelas-pengganti.index', compact('pengajuan'));
    }

    public function approve(KelasPengganti $kelasPengganti)
    {
        if ($kelasPengganti->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $bentrok = KelasPengganti::whereDate(
                'tanggal_pengganti',
                $kelasPengganti->tanggal_pengganti
            )
            ->where('id', '!=', $kelasPengganti->id)
            ->where('status', 'disetujui')
            ->where(function ($query) use ($kelasPengganti) {
                $query->where('dosen_id', $kelasPengganti->dosen_id)
                    ->orWhere('ruang_id', $kelasPengganti->ruang_id);
            })
            ->where('jam_mulai', '<', $kelasPengganti->jam_selesai)
            ->where('jam_selesai', '>', $kelasPengganti->jam_mulai)
            ->exists();

        if ($bentrok) {
            return back()->with('error', 'Tidak dapat menyetujui karena jadwal sudah digunakan.');
        }

        $kelasPengganti->update(['status' => 'disetujui']);

        return back()->with('success', 'Kelas pengganti berhasil disetujui.');
    }

    public function reject(Request $request, KelasPengganti $kelasPengganti)
    {
        $data = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($kelasPengganti->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $keterangan = trim(
            ($kelasPengganti->keterangan ?? '') .
            "\nCatatan Admin: " .
            ($data['catatan_admin'] ?? 'Pengajuan ditolak.')
        );

        $kelasPengganti->update([
            'status' => 'ditolak',
            'keterangan' => $keterangan,
        ]);

        return back()->with('success', 'Pengajuan kelas pengganti ditolak.');
    }
}
