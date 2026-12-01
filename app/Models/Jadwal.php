<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = [
        'mata_kuliah_id',
        'dosen_id',
        'ruang_id',
        'periode_akademik_id',
        'kode_kelas',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kapasitas',
        'status',
    ];

    protected $casts = [
        'kapasitas' => 'integer',
    ];

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function ruang(): BelongsTo
    {
        return $this->belongsTo(Ruang::class, 'ruang_id');
    }

    public function periodeAkademik(): BelongsTo
    {
        return $this->belongsTo(PeriodeAkademik::class, 'periode_akademik_id');
    }

    public function frsDetail(): HasMany
    {
        return $this->hasMany(FrsDetail::class, 'jadwal_id');
    }

    public function kelasPengganti(): HasMany
    {
        return $this->hasMany(KelasPengganti::class, 'jadwal_id');
    }
}
