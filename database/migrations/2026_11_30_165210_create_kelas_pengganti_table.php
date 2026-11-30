<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas_pengganti', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_id')
                ->constrained('jadwal')
                ->restrictOnDelete();

            $table->foreignId('dosen_id')
                ->constrained('dosen')
                ->restrictOnDelete();

            $table->foreignId('ruang_id')
                ->constrained('ruang')
                ->restrictOnDelete();

            $table->date('tanggal_pengganti');
            $table->time('jam_mulai');
            $table->time('jam_selesai');

            $table->enum('status', [
                'menunggu',
                'disetujui',
                'ditolak',
                'dibatalkan'
            ])->default('menunggu');

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->index(
                ['ruang_id', 'tanggal_pengganti'],
                'kelas_pengganti_ruang_tanggal_index'
            );

            $table->index(
                ['dosen_id', 'tanggal_pengganti'],
                'kelas_pengganti_dosen_tanggal_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas_pengganti');
    }
};
