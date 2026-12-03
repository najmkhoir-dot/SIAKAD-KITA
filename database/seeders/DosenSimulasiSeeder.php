<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DosenSimulasiSeeder extends Seeder
{
    public function run(): void
    {
        $daftarDosen = [
            ['Dr. Aditya Pratama', 'L'],
            ['Siti Rahmawati, M.Kom.', 'P'],
            ['Muhammad Rizky Saputra, M.T.', 'L'],
            ['Dewi Anggraini, M.Kom.', 'P'],
            ['Fajar Nugraha, M.T.', 'L'],
            ['Nurul Aisyah, M.Kom.', 'P'],
            ['Rendra Firmansyah, M.Kom.', 'L'],
            ['Putri Maharani, M.T.', 'P'],
            ['Andika Setiawan, M.Kom.', 'L'],
            ['Intan Permatasari, M.Kom.', 'P'],
            ['Bagas Ramadhan, M.T.', 'L'],
        ];

        DB::transaction(function () use ($daftarDosen) {
            foreach ($daftarDosen as $index => $dosen) {
                $nomor = $index + 1;

                $email = sprintf(
                    'dosen%02d@siakad-kita.test',
                    $nomor
                );

                $userId = DB::table('users')
                    ->where('email', $email)
                    ->value('id');

                if (!$userId) {
                    $userId = DB::table('users')->insertGetId([
                        'name' => $dosen[0],
                        'email' => $email,
                        'password' => Hash::make('Dosen123!'),
                        'role' => 'dosen',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('dosen')->updateOrInsert(
                    ['user_id' => $userId],
                    [
                        'nidn' => sprintf('999000%04d', $nomor),
                        'nama_lengkap' => $dosen[0],
                        'gelar_depan' => null,
                        'gelar_belakang' => null,
                        'jenis_kelamin' => $dosen[1],
                        'no_telepon' => sprintf('08130000%04d', $nomor),
                        'alamat' => 'Bandung',
                        'status' => 'aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });

        $this->command->info(
            '11 dosen simulasi berhasil diproses.'
        );
    }
}
