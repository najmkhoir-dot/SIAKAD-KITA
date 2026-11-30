<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruang', function (Blueprint $table) {
            $table->id();

            // Identitas ruangan
            $table->string('kode_ruang', 20)->unique();
            $table->string('nama_ruang', 100);
            $table->string('gedung', 100)->nullable();
            $table->string('lokasi', 150)->nullable();

            // Kapasitas dan fasilitas
            $table->unsignedSmallInteger('kapasitas');
            $table->text('fasilitas')->nullable();

            // Status ruangan
            $table->string('status', 20)->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruang');
    }
};
