<?php

namespace App\Http\Controllers\Mahasiswa;


use App\Http\Controllers\Controller;
use App\Models\Frs;
use App\Models\Mahasiswa;
use App\Models\PeriodeAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Tagihan;

class FrsMahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->firstOrFail();

        $periode = PeriodeAkademik::where('is_active', true)->firstOrFail();

        $tagihanMahasiswa = Tagihan::where('mahasiswa_id', $mahasiswa->id)
            ->where('periode_akademik_id', $periode->id);

        $adaTagihan = (clone $tagihanMahasiswa)->exists();

        $adaTunggakan = (clone $tagihanMahasiswa)
            ->where('status', '!=', 'lunas')
            ->exists();

        $frsDibuka = $adaTagihan && !$adaTunggakan;

        $jadwal = DB::table('jadwal')
            ->join('mata_kuliah', 'jadwal.mata_kuliah_id', '=', 'mata_kuliah.id')
            ->join('dosen', 'jadwal.dosen_id', '=', 'dosen.id')
            ->join('ruang', 'jadwal.ruang_id', '=', 'ruang.id')
            ->where('jadwal.periode_akademik_id', $periode->id)
            ->where('jadwal.status', 'aktif')
            ->where('mata_kuliah.semester_rekomendasi', $mahasiswa->semester_aktif)
            ->select(
                'jadwal.id',
                'jadwal.kode_kelas',
                'jadwal.hari',
                'jadwal.jam_mulai',
                'jadwal.jam_selesai',
                'mata_kuliah.kode_mk',
                'mata_kuliah.nama_mk',
                'mata_kuliah.sks',
                'dosen.nama_lengkap as nama_dosen',
                'ruang.kode_ruang'
            )
            ->orderByRaw("FIELD(jadwal.hari, 'senin','selasa','rabu','kamis','jumat','sabtu','minggu')")
            ->orderBy('jadwal.jam_mulai')
            ->get();

        $frs = Frs::with('frsDetail')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('periode_akademik_id', $periode->id)
            ->first();

        return view('mahasiswa.frs.index', compact(
            'mahasiswa',
            'periode',
            'jadwal',
            'frs',
            'frsDibuka'
        ));

    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_ids' => ['required', 'array', 'min:1'],
            'jadwal_ids.*' => ['required', 'integer', 'distinct'],
        ]);

        $mahasiswa = Mahasiswa::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->firstOrFail();

        $periode = PeriodeAkademik::where('is_active', true)->firstOrFail();

        $tagihanMahasiswa = Tagihan::where('mahasiswa_id', $mahasiswa->id)
            ->where('periode_akademik_id', $periode->id);

        $adaTagihan = (clone $tagihanMahasiswa)->exists();

        $adaTunggakan = (clone $tagihanMahasiswa)
            ->where('status', '!=', 'lunas')
            ->exists();

        if (!$adaTagihan || $adaTunggakan) {
            return redirect()
                ->route('mahasiswa.frs.index')
                ->with('error', 'Pengisian FRS belum dapat dilakukan. Silakan lunasi seluruh tagihan dan tunggu verifikasi admin.');
        }

        DB::transaction(function () use ($request, $mahasiswa, $periode) {
            $frs = Frs::where('mahasiswa_id', $mahasiswa->id)
                ->where('periode_akademik_id', $periode->id)
                ->lockForUpdate()
                ->first();

            if ($frs && in_array($frs->status, ['menunggu', 'disetujui'])) {
                throw ValidationException::withMessages([
                    'jadwal_ids' => 'FRS sudah diajukan atau disetujui dan tidak dapat diubah.',
                ]);
            }

            $jadwal = DB::table('jadwal')
                ->join('mata_kuliah', 'jadwal.mata_kuliah_id', '=', 'mata_kuliah.id')
                ->whereIn('jadwal.id', $request->jadwal_ids)
                ->where('jadwal.periode_akademik_id', $periode->id)
                ->where('jadwal.status', 'aktif')
                ->where('mata_kuliah.semester_rekomendasi', $mahasiswa->semester_aktif)
                ->select(
                    'jadwal.id',
                    'jadwal.hari',
                    'jadwal.jam_mulai',
                    'jadwal.jam_selesai',
                    'mata_kuliah.sks'
                )
                ->get();

            if ($jadwal->count() !== count($request->jadwal_ids)) {
                throw ValidationException::withMessages([
                    'jadwal_ids' => 'Ada jadwal yang tidak valid atau bukan untuk semester aktif Anda.',
                ]);
            }

            $totalSks = (int) $jadwal->sum('sks');

            if ($totalSks > 24) {
                throw ValidationException::withMessages([
                    'jadwal_ids' => 'Total pengambilan melebihi batas 24 SKS.',
                ]);
            }

            for ($i = 0; $i < $jadwal->count(); $i++) {
                for ($j = $i + 1; $j < $jadwal->count(); $j++) {
                    $a = $jadwal[$i];
                    $b = $jadwal[$j];

                    if (
                        $a->hari === $b->hari &&
                        $a->jam_mulai < $b->jam_selesai &&
                        $b->jam_mulai < $a->jam_selesai
                    ) {
                        throw ValidationException::withMessages([
                            'jadwal_ids' => 'Terdapat jadwal kuliah yang waktunya bertabrakan.',
                        ]);
                    }
                }
            }

            if (!$frs) {
                $frs = new Frs();
                $frs->mahasiswa_id = $mahasiswa->id;
                $frs->periode_akademik_id = $periode->id;
            }

            $frs->total_sks = $totalSks;
            $frs->status = 'menunggu';
            $frs->catatan_penolakan = null;
            $frs->tanggal_pengajuan = now();
            $frs->tanggal_persetujuan = null;
            $frs->disetujui_oleh = null;
            $frs->save();

            DB::table('frs_detail')->where('frs_id', $frs->id)->delete();

            foreach ($jadwal as $item) {
                DB::table('frs_detail')->insert([
                    'frs_id' => $frs->id,
                    'jadwal_id' => $item->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('mahasiswa.frs.index')
            ->with('success', 'FRS berhasil diajukan kepada dosen wali.');
    }
}
