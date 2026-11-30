<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();

            // Relasi ke akun pengguna
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // Relasi ke program studi
            $table->foreignId('program_studi_id')
                ->constrained('program_studi')
                ->restrictOnDelete();

            // Identitas mahasiswa
            $table->string('nim', 20)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('jenis_kelamin', 1)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_telepon', 20)->nullable();

            // Status akademik
            $table->string('angkatan', 4);
            $table->string('status', 20)->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
