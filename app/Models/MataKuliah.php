<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';

    protected $fillable = [
        'program_studi_id',
        'kode_mk',
        'nama_mk',
        'sks',
        'semester_rekomendasi',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'sks' => 'integer',
        'semester_rekomendasi' => 'integer',
    ];

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'mata_kuliah_id');
    }
}
