<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\Mahasiswa;
use App\Models\PeriodeAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PembayaranAdminController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with([
            'tagihan.mahasiswa',
            'tagihan.periodeAkademik',
        ])->latest()->get();

        $tagihan = Tagihan::with('mahasiswa')
            ->latest()
            ->get();

        $mahasiswa = Mahasiswa::where('status', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();

        return view('admin.pembayaran.index', compact(
            'pembayaran',
            'tagihan',
            'mahasiswa'
        ));
    }

    public function storeTagihan(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => ['required', 'exists:mahasiswa,id'],
            'jenis_tagihan' => ['required', 'string', 'max:50'],
            'nominal' => ['required', 'numeric', 'min:1'],
            'tanggal_terbit' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['nullable', 'date', 'after_or_equal:tanggal_terbit'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $periode = PeriodeAkademik::where('is_active', true)->firstOrFail();

        $sudahAda = Tagihan::where('mahasiswa_id', $request->mahasiswa_id)
            ->where('periode_akademik_id', $periode->id)
            ->where('jenis_tagihan', $request->jenis_tagihan)
            ->exists();

        if ($sudahAda) {
            return back()->withErrors([
                'jenis_tagihan' => 'Jenis tagihan ini sudah dibuat untuk mahasiswa pada periode aktif.',
            ])->withInput();
        }

        Tagihan::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'periode_akademik_id' => $periode->id,
            'kode_tagihan' => 'TAG-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
            'jenis_tagihan' => $request->jenis_tagihan,
            'nominal' => $request->nominal,
            'tanggal_terbit' => $request->tanggal_terbit,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'status' => 'belum_lunas',
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Tagihan berhasil dibuat.');
    }

    public function setujui($id)
    {
        DB::transaction(function () use ($id) {
            $pembayaran = Pembayaran::lockForUpdate()->findOrFail($id);
            $tagihan = Tagihan::lockForUpdate()->findOrFail($pembayaran->tagihan_id);

            if ($pembayaran->status !== 'menunggu') {
                abort(422, 'Transaksi ini sudah diproses.');
            }

            if ($tagihan->status !== 'belum_lunas') {
                abort(422, 'Tagihan sudah lunas atau dibatalkan.');
            }

            $pembayaran->update([
                'status' => 'berhasil',
                'keterangan' => 'Pembayaran simulasi disetujui oleh admin.',
            ]);

            $tagihan->update([
                'status' => 'lunas',
            ]);
        });

        return back()->with('success', 'Pembayaran disetujui dan tagihan ditandai lunas.');
    }

    public function tolak(Request $request, $id)
    {
        $request->validate([
            'keterangan' => ['required', 'string', 'max:1000'],
        ]);

        $pembayaran = Pembayaran::findOrFail($id);

        if ($pembayaran->status !== 'menunggu') {
            return back()->with('error', 'Transaksi ini sudah diproses.');
        }

        $pembayaran->update([
            'status' => 'gagal',
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Pembayaran ditolak. Tagihan tetap belum lunas.');
    }
}
