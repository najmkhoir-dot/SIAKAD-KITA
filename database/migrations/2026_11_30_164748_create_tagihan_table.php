<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();

            // Relasi mahasiswa dan periode akademik
            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswa')
                ->restrictOnDelete();

            $table->foreignId('periode_akademik_id')
                ->constrained('periode_akademik')
                ->restrictOnDelete();

            // Informasi tagihan
            $table->string('kode_tagihan', 40)->unique();
            $table->string('jenis_tagihan', 50);
            $table->decimal('nominal', 15, 2);
            $table->date('tanggal_terbit');
            $table->date('tanggal_jatuh_tempo')->nullable();

            // Status pembayaran
            $table->enum('status', [
                'belum_lunas',
                'lunas',
                'dibatalkan'
            ])->default('belum_lunas');

            $table->text('keterangan')->nullable();

            $table->timestamps();

            // Satu jenis tagihan hanya sekali untuk mahasiswa
            // pada satu periode akademik
            $table->unique(
                ['mahasiswa_id', 'periode_akademik_id', 'jenis_tagihan'],
                'tagihan_mahasiswa_periode_jenis_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
