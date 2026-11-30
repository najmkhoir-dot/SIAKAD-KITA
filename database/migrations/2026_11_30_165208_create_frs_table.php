<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('frs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswa')
                ->restrictOnDelete();

            $table->foreignId('periode_akademik_id')
                ->constrained('periode_akademik')
                ->restrictOnDelete();

            $table->unsignedTinyInteger('total_sks')->default(0);

            $table->enum('status', [
                'draft',
                'menunggu',
                'disetujui',
                'ditolak'
            ])->default('draft');

            $table->text('catatan_penolakan')->nullable();

            $table->foreignId('disetujui_oleh')
                ->nullable()
                ->constrained('dosen')
                ->nullOnDelete();

            $table->dateTime('tanggal_pengajuan')->nullable();
            $table->dateTime('tanggal_persetujuan')->nullable();

            $table->timestamps();

            $table->unique(
                ['mahasiswa_id', 'periode_akademik_id'],
                'frs_mahasiswa_periode_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('frs');
    }
};
