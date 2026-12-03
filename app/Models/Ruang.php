<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruang extends Model
{
    protected $table = 'ruang';

    protected $fillable = [
        'kode_ruang',
        'nama_ruang',
        'gedung',
        'lokasi',
        'kapasitas',
        'fasilitas',
        'status',
    ];

    protected $casts = [
        'kapasitas' => 'integer',
    ];

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'ruang_id');
    }

    public function kelasPengganti(): HasMany
    {
        return $this->hasMany(KelasPengganti::class, 'ruang_id');
    }
    public function peminjaman(): HasMany
    {
        return $this->hasMany(PeminjamanRuang::class, 'ruang_id');
    }
}
