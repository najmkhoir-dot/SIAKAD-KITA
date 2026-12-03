<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MataKuliahSemester1Sampai5Seeder extends Seeder
{
    public function run(): void
    {
        // Mengambil program studi dari data mata kuliah yang sudah ada.
        $programStudiId = DB::table('mata_kuliah')
            ->where('kode_mk', 'KL')
            ->value('program_studi_id');

        if (!$programStudiId) {
            throw new RuntimeException(
                'Program studi belum ditemukan. Periksa data program studi terlebih dahulu.'
            );
        }

        $data = [
            // SEMESTER 1
            ['KL', 'Kalkulus 1', 2, 1],
            ['MK-S1-02', 'Algoritma dan Pemrograman', 4, 1],
            ['MK-S1-03', 'Praktikum Algoritma dan Pemrograman', 1, 1],
            ['MK-S1-04', 'Aplikasi Komputer', 2, 1],
            ['MK-S1-05', 'Praktikum Aplikasi Komputer', 1, 1],
            ['MK-S1-06', 'Logika Matematika', 2, 1],
            ['MK-S1-07', 'Organisasi dan Arsitektur Komputer', 2, 1],
            ['MK-S1-08', 'Praktikum Organisasi dan Arsitektur Komputer', 1, 1],
            ['MK-S1-09', 'Pendidikan Pancasila', 2, 1],
            ['MK-S1-10', 'Bahasa Inggris 1', 2, 1],
            ['MK-S1-11', 'Latihan Dasar Kepemimpinan', 2, 1],

            // SEMESTER 2
            ['MK-S2-01', 'Struktur Data', 4, 2],
            ['MK-S2-02', 'Praktikum Struktur Data', 1, 2],
            ['MK-S2-03', 'Kalkulus 2', 2, 2],
            ['MK-S2-04', 'Matematika Diskrit', 4, 2],
            ['MK-S2-05', 'Pemrograman Web', 2, 2],
            ['MK-S2-06', 'Praktikum Pemrograman Web', 1, 2],
            ['MK-S2-07', 'Bahasa Inggris 2', 2, 2],
            ['MK-S2-08', 'Praktikum Bahasa Inggris 2', 1, 2],
            ['MK-S2-09', 'Pendidikan Kewarganegaraan', 2, 2],
            ['MK-S2-10', 'Pendidikan Keahmadyanian', 2, 2],

            // SEMESTER 3
            ['MK-S3-01', 'Aljabar Linear', 2, 3],
            ['MK-S3-02', 'Statistika dan Probabilitas', 2, 3],
            ['MK-S3-03', 'Basis Data', 4, 3],
            ['MK-S3-04', 'Praktikum Basis Data', 1, 3],
            ['MK-S3-05', 'Pemrograman Objek 1', 2, 3],
            ['MK-S3-06', 'Praktikum Pemrograman Objek 1', 1, 3],
            ['MK-S3-07', 'Komunikasi Data dan Jaringan Komputer', 2, 3],
            ['MK-S3-08', 'Praktikum Komunikasi Data dan Jaringan Komputer', 1, 3],
            ['MK-S3-09', 'Sistem Keamanan Informasi', 2, 3],
            ['MK-S3-10', 'Pengantar Sistem Informasi', 2, 3],

            // SEMESTER 4
            ['MK-S4-01', 'Matematika Informatika', 2, 4],
            ['MK-S4-02', 'Pemrograman Objek 2', 2, 4],
            ['MK-S4-03', 'Praktikum Pemrograman Objek 2', 1, 4],
            ['MK-S4-04', 'Rekayasa Perangkat Lunak', 4, 4],
            ['MK-S4-05', 'Analisis dan Perancangan Algoritma', 2, 4],
            ['MK-S4-06', 'Analisis dan Perancangan Perangkat Lunak', 2, 4],
            ['MK-S4-07', 'Praktikum Analisis dan Perancangan Perangkat Lunak', 1, 4],
            ['MK-S4-08', 'Sistem Operasi', 2, 4],
            ['MK-S4-09', 'Praktikum Sistem Operasi', 1, 4],
            ['MK-S4-10', 'Kecerdasan Buatan', 2, 4],
            ['MK-S4-11', 'Praktikum Kecerdasan Buatan', 1, 4],

            // SEMESTER 5
            ['MK-S5-01', 'Metode dan Analisis Numerik', 2, 5],
            ['MK-S5-02', 'Data Warehouse dan Data Mining', 2, 5],
            ['MK-S5-03', 'Implementasi Perangkat Lunak', 2, 5],
            ['MK-S5-04', 'Praktikum Implementasi Perangkat Lunak', 1, 5],
            ['MK-S5-05', 'Manajemen Proyek', 2, 5],
            ['MK-S5-06', 'Praktikum Manajemen Proyek', 1, 5],
            ['MK-S5-07', 'Sistem Multimedia', 2, 5],
            ['MK-S5-08', 'Praktikum Sistem Multimedia', 1, 5],
            ['MK-S5-09', 'Bahasa Indonesia', 2, 5],
            ['MK-S5-10', 'Pengenalan Pola (AIG)', 2, 5],
            ['MK-S5-11', 'Pengolahan Citra Digital (AIG)', 2, 5],
            ['MK-S5-12', 'Analisis Kebutuhan Perangkat Lunak (DSE)', 2, 5],
            ['MK-S5-13', 'Pemodelan Perangkat Lunak (DSE)', 2, 5],
        ];

        DB::transaction(function () use ($data, $programStudiId) {
            $waktu = now();

            $rows = array_map(function ($item) use ($programStudiId, $waktu) {
                return [
                    'program_studi_id' => $programStudiId,
                    'kode_mk' => $item[0],
                    'nama_mk' => $item[1],
                    'sks' => $item[2],
                    'semester_rekomendasi' => $item[3],
                    'deskripsi' => null,
                    'status' => 'aktif',
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ];
            }, $data);

            DB::table('mata_kuliah')->upsert(
                $rows,
                ['kode_mk'],
                [
                    'program_studi_id',
                    'nama_mk',
                    'sks',
                    'semester_rekomendasi',
                    'deskripsi',
                    'status',
                    'updated_at',
                ]
            );
        });

        $this->command->info('Data 55 mata kuliah semester 1 sampai 5 berhasil diproses.');
    }
}
