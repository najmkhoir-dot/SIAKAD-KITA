<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PembayaranMahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->firstOrFail();

        $tagihan = Tagihan::with(['periodeAkademik', 'pembayaran'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->get();

        return view('mahasiswa.pembayaran.index', compact(
            'mahasiswa',
            'tagihan'
        ));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => ['required', 'in:transfer_simulasi,qr_simulasi,tunai_simulasi'],
        ]);

        $mahasiswa = Mahasiswa::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->firstOrFail();

        DB::transaction(function () use ($id, $mahasiswa, $request) {
            $tagihan = Tagihan::where('mahasiswa_id', $mahasiswa->id)
                ->lockForUpdate()
                ->findOrFail($id);

            if ($tagihan->status !== 'belum_lunas') {
                abort(422, 'Tagihan ini tidak dapat dibayar.');
            }

            $transaksiMenunggu = Pembayaran::where('tagihan_id', $tagihan->id)
                ->where('status', 'menunggu')
                ->exists();

            if ($transaksiMenunggu) {
                abort(422, 'Pembayaran untuk tagihan ini masih menunggu verifikasi admin.');
            }

            Pembayaran::create([
                'tagihan_id' => $tagihan->id,
                'kode_transaksi' => 'SIM-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5)),
                'nominal_bayar' => $tagihan->nominal,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status' => 'menunggu',
                'tanggal_pembayaran' => now(),
                'keterangan' => 'Transaksi simulasi, tidak melibatkan uang sungguhan.',
            ]);
        });

        return redirect()
            ->route('mahasiswa.pembayaran.index')
            ->with('success', 'Pembayaran simulasi berhasil diajukan. Silakan menunggu verifikasi admin.');
    }
}
