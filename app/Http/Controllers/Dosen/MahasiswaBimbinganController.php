<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Support\SimulationContext;

class MahasiswaBimbinganController extends Controller
{
    public function index()
    {
        $dosen = SimulationContext::dosen();

        $mahasiswa = $dosen->mahasiswaBimbingan()
            ->orderBy('nama_lengkap')
            ->get();

        return view('dosen.mahasiswa-bimbingan.index', compact(
            'dosen',
            'mahasiswa'
        ));
    }
}
