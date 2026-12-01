<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;
use RuntimeException;

class PenggunaUjiSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil konfigurasi akun uji dari .env
        $dosenEmail = env('TEST_DOSEN_EMAIL');
        $dosenPassword = env('TEST_DOSEN_PASSWORD');

        $mahasiswaEmail = env('TEST_MAHASISWA_EMAIL');
        $mahasiswaPassword = env('TEST_MAHASISWA_PASSWORD');

        if (
            empty($dosenEmail) ||
            empty($dosenPassword) ||
            empty($mahasiswaEmail) ||
            empty($mahasiswaPassword)
        ) {
            throw new RuntimeException(
                'Konfigurasi akun uji Dosen dan Mahasiswa belum lengkap di .env'
            );
        }

        // Ambil Program Studi Informatika
        $programStudi = ProgramStudi::where(
            'kode_prodi',
            'IF'
        )->firstOrFail();

        // =====================================
        // MEMBUAT AKUN DOSEN
        // =====================================

        $userDosen = User::firstOrNew([
            'email' => $dosenEmail,
        ]);

        if (!$userDosen->exists) {
            $userDosen->name = 'Dosen Uji SIAKAD';
            $userDosen->password = $dosenPassword;
        }

        $userDosen->role = 'dosen';
        $userDosen->save();

        $dosen = Dosen::updateOrCreate(
            [
                'user_id' => $userDosen->id,
            ],
            [
                'nidn' => '0000000001',
                'nama_lengkap' => 'Dosen Uji SIAKAD',
                'jenis_kelamin' => 'L',
                'no_telepon' => '081234567890',
                'alamat' => 'Bandung',
                'status' => 'aktif',
            ]
        );

        // =====================================
        // MEMBUAT AKUN MAHASISWA
        // =====================================

        $userMahasiswa = User::firstOrNew([
            'email' => $mahasiswaEmail,
        ]);

        if (!$userMahasiswa->exists) {
            $userMahasiswa->name = 'Mahasiswa Uji SIAKAD';
            $userMahasiswa->password = $mahasiswaPassword;
        }

        $userMahasiswa->role = 'mahasiswa';
        $userMahasiswa->save();

        Mahasiswa::updateOrCreate(
            [
                'user_id' => $userMahasiswa->id,
            ],
            [
                'program_studi_id' => $programStudi->id,
                'dosen_wali_id' => $dosen->id,
                'nim' => '2026000001',
                'nama_lengkap' => 'Mahasiswa Uji SIAKAD',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-01-01',
                'alamat' => 'Bandung',
                'no_telepon' => '081234567891',
                'angkatan' => '2026',
                'status' => 'aktif',
            ]
        );
    }
}
