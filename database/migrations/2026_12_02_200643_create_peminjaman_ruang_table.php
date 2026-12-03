<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman_ruang', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ruang_id')
                ->constrained('ruang')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('disetujui_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('tanggal_peminjaman');
            $table->time('jam_mulai');
            $table->time('jam_selesai');

            $table->string('keperluan', 255);
            $table->unsignedSmallInteger('jumlah_peserta')->default(1);

            $table->enum('status', [
                'menunggu',
                'disetujui',
                'ditolak',
            ])->default('menunggu');

            $table->text('catatan_admin')->nullable();

            $table->timestamps();

            $table->index(
                ['ruang_id', 'tanggal_peminjaman', 'status'],
                'peminjaman_ruang_tanggal_status_index'
            );

            $table->index(
                ['user_id', 'status'],
                'peminjaman_user_status_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman_ruang');
    }
};
