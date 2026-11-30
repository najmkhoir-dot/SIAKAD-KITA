<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            // Relasi ke tagihan
            $table->foreignId('tagihan_id')
                ->constrained('tagihan')
                ->restrictOnDelete();

            // Identitas transaksi
            $table->string('kode_transaksi', 50)->unique();
            $table->string('ref_bank', 100)->nullable()->unique();

            // Detail pembayaran
            $table->decimal('nominal_bayar', 15, 2);
            $table->string('metode_pembayaran', 30)->nullable();

            // Status transaksi
            $table->enum('status', [
                'menunggu',
                'berhasil',
                'gagal',
                'dibatalkan'
            ])->default('menunggu');

            $table->dateTime('tanggal_pembayaran')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->index(['tagihan_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
