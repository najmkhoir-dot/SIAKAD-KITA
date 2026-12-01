<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProgramStudi;

class ProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        ProgramStudi::updateOrCreate(
            ['kode_prodi' => 'IF'],
            [
                'nama_prodi' => 'Informatika',
                'jenjang' => 'S1',
                'status' => 'aktif',
            ]
        );
    }
}
