<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodeAkademik extends Model
{
    protected $table = 'periode_akademik';

    protected $fillable = [
        'kode_periode',
        'tahun_akademik',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean',
    ];

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'periode_akademik_id');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'periode_akademik_id');
    }

    public function frs(): HasMany
    {
        return $this->hasMany(Frs::class, 'periode_akademik_id');
    }
}
