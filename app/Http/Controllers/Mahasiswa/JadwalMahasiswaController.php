<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\PeriodeAkademik;
use Illuminate\Support\Facades\DB;

class JadwalMahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->firstOrFail();

        $periode = PeriodeAkademik::where('is_active', true)->first();

        $jadwal = collect();

        if ($periode) {
            $jadwal = DB::table('jadwal')
                ->join('frs_detail', 'jadwal.id', '=', 'frs_detail.jadwal_id')
                ->join('frs', 'frs_detail.frs_id', '=', 'frs.id')
                ->join('mata_kuliah', 'jadwal.mata_kuliah_id', '=', 'mata_kuliah.id')
                ->join('dosen', 'jadwal.dosen_id', '=', 'dosen.id')
                ->join('ruang', 'jadwal.ruang_id', '=', 'ruang.id')
                ->where('frs.mahasiswa_id', $mahasiswa->id)
                ->where('frs.periode_akademik_id', $periode->id)
                ->where('frs.status', 'disetujui')
                ->where('jadwal.periode_akademik_id', $periode->id)
                ->where('jadwal.status', 'aktif')
                ->select(
                    'jadwal.id',
                    'jadwal.kode_kelas',
                    'mata_kuliah.kode_mk',
                    'mata_kuliah.nama_mk',
                    'mata_kuliah.sks',
                    'mata_kuliah.semester_rekomendasi',
                    'dosen.nama_lengkap as nama_dosen',
                    'ruang.nama_ruang',
                    'ruang.kode_ruang',
                    'jadwal.hari',
                    'jadwal.jam_mulai',
                    'jadwal.jam_selesai'
                )
                ->distinct()
                ->orderByRaw("
                    FIELD(jadwal.hari,
                    'senin','selasa','rabu','kamis','jumat')
                ")
                ->orderBy('jadwal.jam_mulai')
                ->get();
        }

        return view('mahasiswa.jadwal.index', compact(
            'mahasiswa',
            'periode',
            'jadwal'
        ));
    }
}
