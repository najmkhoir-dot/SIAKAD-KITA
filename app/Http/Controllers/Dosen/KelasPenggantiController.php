<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\KelasPengganti;
use App\Models\PeriodeAkademik;
use App\Models\PeminjamanRuang;
use App\Models\Ruang;
use App\Support\SimulationContext;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KelasPenggantiController extends Controller
{
    public function index()
    {
        $dosen = SimulationContext::dosen();

        $pengajuan = KelasPengganti::with(['jadwal.mataKuliah', 'ruang'])
            ->where('dosen_id', $dosen->id)
            ->latest()
            ->paginate(15);

        $jadwal = Jadwal::with('mataKuliah')
            ->where('dosen_id', $dosen->id)
            ->where('status', 'aktif')
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $ruangan = Ruang::where('status', 'aktif')
            ->orderBy('kode_ruang')
            ->get();

        return view('dosen.kelas-pengganti.index', compact(
            'dosen', 'pengajuan', 'jadwal', 'ruangan'
        ));
    }

    public function store(Request $request)
    {
        $dosen = SimulationContext::dosen();

        $data = $request->validate([
            'jadwal_id' => ['required', 'exists:jadwal,id'],
            'ruang_id' => ['required', 'exists:ruang,id'],
            'tanggal_pengganti' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $jadwal = Jadwal::whereKey($data['jadwal_id'])
            ->where('dosen_id', $dosen->id)
            ->where('status', 'aktif')
            ->firstOrFail();

        $ruang = Ruang::whereKey($data['ruang_id'])
            ->where('status', 'aktif')
            ->firstOrFail();

        $periode = PeriodeAkademik::where('is_active', true)->firstOrFail();

        if (
            $data['tanggal_pengganti'] < $periode->tanggal_mulai->toDateString() ||
            $data['tanggal_pengganti'] > $periode->tanggal_selesai->toDateString()
        ) {
            throw ValidationException::withMessages([
                'tanggal_pengganti' => 'Tanggal harus berada dalam periode akademik aktif.',
            ]);
        }

        if ($ruang->kapasitas < ($jadwal->kapasitas ?? 1)) {
            throw ValidationException::withMessages([
                'ruang_id' => 'Kapasitas ruangan tidak mencukupi.',
            ]);
        }

        $bentrokJadwal = Jadwal::where('status', 'aktif')
            ->where('hari', strtolower(\Carbon\Carbon::parse($data['tanggal_pengganti'])->locale('id')->dayName))
            ->where('ruang_id', $ruang->id)
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->exists();

        // Pengecekan hari menggunakan nama hari Indonesia.
        $hari = [
            1 => 'senin', 2 => 'selasa', 3 => 'rabu',
            4 => 'kamis', 5 => 'jumat', 6 => 'sabtu', 7 => 'minggu',
        ][\Carbon\Carbon::parse($data['tanggal_pengganti'])->dayOfWeekIso];

        $bentrokJadwal = Jadwal::where('status', 'aktif')
            ->where('hari', $hari)
            ->where(function ($query) use ($dosen, $ruang) {
                $query->where('dosen_id', $dosen->id)
                    ->orWhere('ruang_id', $ruang->id);
            })
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->exists();

        $bentrokPengganti = KelasPengganti::whereDate(
                'tanggal_pengganti', $data['tanggal_pengganti']
            )
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->where(function ($query) use ($dosen, $ruang) {
                $query->where('dosen_id', $dosen->id)
                    ->orWhere('ruang_id', $ruang->id);
            })
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->exists();

        $bentrokPinjam = PeminjamanRuang::where('ruang_id', $ruang->id)
            ->whereDate('tanggal_peminjaman', $data['tanggal_pengganti'])
            ->where('status', 'disetujui')
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->exists();

        if ($bentrokJadwal || $bentrokPengganti || $bentrokPinjam) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jadwal dosen atau ruangan berbenturan dengan kegiatan lain.',
            ]);
        }

        KelasPengganti::create([
            'jadwal_id' => $jadwal->id,
            'dosen_id' => $dosen->id,
            'ruang_id' => $ruang->id,
            'tanggal_pengganti' => $data['tanggal_pengganti'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'status' => 'menunggu',
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        return back()->with('success', 'Pengajuan kelas pengganti berhasil dikirim.');
    }

    public function cancel(KelasPengganti $kelasPengganti)
    {
        $dosen = SimulationContext::dosen();

        abort_unless($kelasPengganti->dosen_id === $dosen->id, 403);

        if ($kelasPengganti->status !== 'menunggu') {
            return back()->with('error', 'Hanya pengajuan yang masih menunggu yang dapat dibatalkan.');
        }

        $kelasPengganti->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Pengajuan berhasil dibatalkan.');
    }
}
