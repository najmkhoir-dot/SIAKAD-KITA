<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();

            // Relasi mata kuliah, dosen, ruang, dan periode
            $table->foreignId('mata_kuliah_id')
                ->constrained('mata_kuliah')
                ->restrictOnDelete();

            $table->foreignId('dosen_id')
                ->constrained('dosen')
                ->restrictOnDelete();

            $table->foreignId('ruang_id')
                ->constrained('ruang')
                ->restrictOnDelete();

            $table->foreignId('periode_akademik_id')
                ->constrained('periode_akademik')
                ->restrictOnDelete();

            // Identitas kelas
            $table->string('kode_kelas', 20);

            // Waktu perkuliahan
            $table->enum('hari', [
                'senin',
                'selasa',
                'rabu',
                'kamis',
                'jumat',
                'sabtu',
                'minggu'
            ]);

            $table->time('jam_mulai');
            $table->time('jam_selesai');

            // Informasi kapasitas dan status
            $table->unsignedSmallInteger('kapasitas');
            $table->string('status', 20)->default('aktif');

            $table->timestamps();

            // Mempermudah pencarian jadwal
            $table->index(
                ['periode_akademik_id', 'hari', 'ruang_id'],
                'jadwal_periode_hari_ruang_index'
            );

            $table->index(
                ['periode_akademik_id', 'dosen_id', 'hari'],
                'jadwal_periode_dosen_hari_index'
            );

            $table->unique(
                ['mata_kuliah_id', 'periode_akademik_id', 'kode_kelas'],
                'jadwal_mk_periode_kelas_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
