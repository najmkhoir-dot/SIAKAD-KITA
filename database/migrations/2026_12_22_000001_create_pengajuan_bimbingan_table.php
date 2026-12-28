<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_bimbingan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('dosen')->restrictOnDelete();
            $table->string('topik', 150);
            $table->text('keterangan')->nullable();
            $table->date('tanggal_usulan')->nullable();
            $table->time('jam_usulan')->nullable();
            $table->date('tanggal_bimbingan')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'selesai'])
                ->default('menunggu');
            $table->text('catatan_dosen')->nullable();
            $table->timestamps();

            $table->index(['dosen_id', 'status']);
            $table->index(['mahasiswa_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_bimbingan');
    }
};
