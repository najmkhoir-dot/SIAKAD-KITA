<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('frs_detail', function (Blueprint $table) {
            $table->id();

            $table->foreignId('frs_id')
                ->constrained('frs')
                ->cascadeOnDelete();

            $table->foreignId('jadwal_id')
                ->constrained('jadwal')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                ['frs_id', 'jadwal_id'],
                'frs_detail_jadwal_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('frs_detail');
    }
};
