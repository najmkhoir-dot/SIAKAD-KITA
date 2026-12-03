<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\PeriodeAkademik;
use Illuminate\Support\Facades\DB;

class JadwalDosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->firstOrFail();

        $periode = PeriodeAkademik::where('is_active', true)->first();

        $jadwal = collect();

        if ($periode) {
            $jadwal = DB::table('jadwal')
                ->join('mata_kuliah', 'jadwal.mata_kuliah_id', '=', 'mata_kuliah.id')
                ->join('ruang', 'jadwal.ruang_id', '=', 'ruang.id')
                ->where('jadwal.periode_akademik_id', $periode->id)
                ->where('jadwal.dosen_id', $dosen->id)
                ->where('jadwal.status', 'aktif')
                ->select(
                    'jadwal.id',
                    'mata_kuliah.kode_mk',
                    'mata_kuliah.nama_mk',
                    'mata_kuliah.sks',
                    'mata_kuliah.semester_rekomendasi',
                    'ruang.nama_ruang',
                    'ruang.kode_ruang',
                    'jadwal.kode_kelas',
                    'jadwal.hari',
                    'jadwal.jam_mulai',
                    'jadwal.jam_selesai'
                )
                ->orderByRaw("
                    FIELD(jadwal.hari,
                    'senin','selasa','rabu','kamis','jumat')
                ")
                ->orderBy('jadwal.jam_mulai')
                ->get();
        }

        return view('dosen.jadwal.index', compact(
            'dosen',
            'periode',
            'jadwal'
        ));
    }
}
