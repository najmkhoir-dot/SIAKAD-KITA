<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PeriodeAkademik;

class PeriodeAkademikSeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan periode akademik lainnya
        PeriodeAkademik::where(
            'kode_periode',
            '!=',
            '2026/2027-G'
        )->update([
            'is_active' => false,
        ]);

        // Buat atau perbarui periode akademik
        PeriodeAkademik::updateOrCreate(
            [
                'kode_periode' => '2026/2027-G',
            ],
            [
                'tahun_akademik' => '2026/2027',
                'semester' => 'ganjil',
                'tanggal_mulai' => '2026-09-01',
                'tanggal_selesai' => '2027-01-31',
                'is_active' => true,
                'status' => 'aktif',
            ]
        );
    }
}
