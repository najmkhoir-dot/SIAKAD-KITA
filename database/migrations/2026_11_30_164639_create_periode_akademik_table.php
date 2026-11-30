<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_akademik', function (Blueprint $table) {
            $table->id();

            // Identitas periode akademik
            $table->string('kode_periode', 20)->unique();
            $table->string('tahun_akademik', 9);
            $table->enum('semester', ['ganjil', 'genap']);

            // Rentang waktu perkuliahan
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            // Pengaturan periode
            $table->boolean('is_active')->default(false);
            $table->string('status', 20)->default('akan_datang');

            $table->timestamps();

            // Mempermudah pencarian periode aktif
            $table->index(['is_active', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_akademik');
    }
};
