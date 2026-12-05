<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\KelasPengganti;
use App\Models\PeminjamanRuang;
use App\Models\PeriodeAkademik;
use App\Models\Ruang;
use App\Support\SimulationContext;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanRuangController extends Controller
{
    private function hariIndonesia(string $tanggal): string
    {
        return [
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
            7 => 'minggu',
        ][Carbon::parse($tanggal)->dayOfWeekIso];
    }

    private function cekBentrok(
        int $ruangId,
        string $tanggal,
        string $mulai,
        string $selesai,
        ?int $abaikanPeminjaman = null
    ): bool {
        $hari = $this->hariIndonesia($tanggal);

        $periodeAktif = PeriodeAkademik::where('is_active', true)
            ->first();

        if ($periodeAktif) {
            $jadwalBentrok = Jadwal::where('ruang_id', $ruangId)
                ->where('periode_akademik_id', $periodeAktif->id)
                ->where('hari', $hari)
                ->where('status', 'aktif')
                ->where('jam_mulai', '<', $selesai)
                ->where('jam_selesai', '>', $mulai)
                ->exists();

            if ($jadwalBentrok) {
                return true;
            }
        }

        $kelasPenggantiBentrok = KelasPengganti::where('ruang_id', $ruangId)
            ->whereDate('tanggal_pengganti', $tanggal)
            ->where('status', 'disetujui')
            ->where('jam_mulai', '<', $selesai)
            ->where('jam_selesai', '>', $mulai)
            ->exists();

        if ($kelasPenggantiBentrok) {
            return true;
        }

        $peminjamanBentrok = PeminjamanRuang::where('ruang_id', $ruangId)
            ->whereDate('tanggal_peminjaman', $tanggal)
            ->where('status', 'disetujui')
            ->where('jam_mulai', '<', $selesai)
            ->where('jam_selesai', '>', $mulai)
            ->when($abaikanPeminjaman, function ($query) use ($abaikanPeminjaman) {
                $query->where('id', '!=', $abaikanPeminjaman);
            })
            ->exists();

        return $peminjamanBentrok;
    }

    public function index(Request $request)
    {
        $tanggal = $request->input(
            'tanggal',
            now()->toDateString()
        );

        $request->validate([
            'tanggal' => ['nullable', 'date'],
        ]);

        $hari = $this->hariIndonesia($tanggal);

        $periodeAktif = PeriodeAkademik::where('is_active', true)
            ->first();

        $ruangan = Ruang::where('status', 'aktif')
            ->with([
                'jadwal' => function ($query) use ($hari, $periodeAktif) {
                    $query->where('hari', $hari)
                        ->where('status', 'aktif');

                    if ($periodeAktif) {
                        $query->where(
                            'periode_akademik_id',
                            $periodeAktif->id
                        );
                    } else {
                        $query->whereRaw('1 = 0');
                    }
                },
                'kelasPengganti' => function ($query) use ($tanggal) {
                    $query->whereDate('tanggal_pengganti', $tanggal)
                        ->where('status', 'disetujui');
                },
                'peminjaman' => function ($query) use ($tanggal) {
                    $query->whereDate('tanggal_peminjaman', $tanggal)
                        ->where('status', 'disetujui');
                },
            ])
            ->orderBy('kode_ruang')
            ->get();

        foreach ($ruangan as $ruang) {
            $terpakai = collect();

            foreach ($ruang->jadwal as $jadwal) {
                $terpakai->push([
                    'mulai' => $jadwal->jam_mulai,
                    'selesai' => $jadwal->jam_selesai,
                    'keperluan' => 'Perkuliahan ' . $jadwal->kode_kelas,
                ]);
            }

            foreach ($ruang->kelasPengganti as $kelas) {
                $terpakai->push([
                    'mulai' => $kelas->jam_mulai,
                    'selesai' => $kelas->jam_selesai,
                    'keperluan' => 'Kelas Pengganti',
                ]);
            }

            foreach ($ruang->peminjaman as $pinjam) {
                $terpakai->push([
                    'mulai' => $pinjam->jam_mulai,
                    'selesai' => $pinjam->jam_selesai,
                    'keperluan' => 'Peminjaman Ruangan',
                ]);
            }

            $ruang->jadwal_harian = $terpakai
                ->sortBy('mulai')
                ->values();

            $ruang->is_available = $terpakai->isEmpty();
        }

        return view('peminjaman-ruang.index', compact(
            'ruangan',
            'tanggal'
        ));
    }

    public function create()
    {
        $ruangan = Ruang::where('status', 'aktif')
            ->orderBy('kode_ruang')
            ->get();

        return view('peminjaman-ruang.create', compact('ruangan'));
    }

    public function store(Request $request)
    {
        abort_unless(
            in_array(SimulationContext::role(), ['mahasiswa', 'dosen']),
            403
        );

        $validated = $request->validate([
            'ruang_id' => ['required', 'exists:ruang,id'],
            'tanggal_peminjaman' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => [
                'required',
                'date_format:H:i',
                'after:jam_mulai',
            ],
            'keperluan' => ['required', 'string', 'max:255'],
            'jumlah_peserta' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],
        ]);

        $ruang = Ruang::findOrFail($validated['ruang_id']);

        if ($ruang->status !== 'aktif') {
            throw ValidationException::withMessages([
                'ruang_id' => 'Ruangan sedang tidak aktif.',
            ]);
        }

        if ($validated['jumlah_peserta'] > $ruang->kapasitas) {
            throw ValidationException::withMessages([
                'jumlah_peserta' => 'Jumlah peserta melebihi kapasitas ruangan.',
            ]);
        }

        if (
            $validated['tanggal_peminjaman'] === now()->toDateString()
            && $validated['jam_mulai'] <= now()->format('H:i')
        ) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jam mulai harus lebih dari waktu sekarang.',
            ]);
        }

        if ($this->cekBentrok(
            $ruang->id,
            $validated['tanggal_peminjaman'],
            $validated['jam_mulai'],
            $validated['jam_selesai']
        )) {
            throw ValidationException::withMessages([
                'ruang_id' => 'Ruangan sudah memiliki jadwal pada waktu tersebut.',
            ]);
        }

        PeminjamanRuang::create([
            ...$validated,
            'user_id' => SimulationContext::userId(),
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('peminjaman-saya')
            ->with('success', 'Permintaan peminjaman berhasil dikirim dan menunggu persetujuan admin.');
    }

    public function mine(Request $request)
    {
        $peminjaman = PeminjamanRuang::with('ruang', 'adminPenyetuju')
            ->where('user_id', SimulationContext::userId())
            ->latest()
            ->paginate(10);

        return view('peminjaman-ruang.mine', compact('peminjaman'));
    }

    public function adminIndex()
    {
        $peminjaman = PeminjamanRuang::with('ruang', 'pemohon')
            ->latest()
            ->paginate(15);

        return view('admin.peminjaman-ruang.index', compact('peminjaman'));
    }

    public function approve(Request $request, int $id)
    {
        $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $id) {
            $peminjaman = PeminjamanRuang::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Permintaan ini sudah diproses sebelumnya.',
                ]);
            }

            $ruang = Ruang::whereKey($peminjaman->ruang_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($ruang->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'ruang' => 'Ruangan sudah tidak aktif.',
                ]);
            }

            if ($this->cekBentrok(
                $ruang->id,
                $peminjaman->tanggal_peminjaman->toDateString(),
                $peminjaman->jam_mulai,
                $peminjaman->jam_selesai,
                $peminjaman->id
            )) {
                throw ValidationException::withMessages([
                    'jadwal' => 'Tidak dapat menyetujui. Jadwal ruangan bertabrakan dengan penggunaan lain.',
                ]);
            }

            $peminjaman->update([
                'status' => 'disetujui',
                'disetujui_oleh' => $request->user()->id,
                'catatan_admin' => $request->catatan_admin,
            ]);
        });

        return back()->with(
            'success',
            'Peminjaman berhasil disetujui.'
        );
    }

    public function reject(Request $request, int $id)
    {
        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:2000'],
        ]);

        $peminjaman = PeminjamanRuang::findOrFail($id);

        if ($peminjaman->status !== 'menunggu') {
            return back()->with(
                'error',
                'Permintaan ini sudah diproses sebelumnya.'
            );
        }

        $peminjaman->update([
            'status' => 'ditolak',
            'disetujui_oleh' => $request->user()->id,
            'catatan_admin' => $validated['catatan_admin'],
        ]);

        return back()->with(
            'success',
            'Permintaan peminjaman ditolak.'
        );
    }
}
