<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $fillable = [
        'user_id',
        'nidn',
        'nama_lengkap',
        'gelar_depan',
        'gelar_belakang',
        'jenis_kelamin',
        'no_telepon',
        'alamat',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'dosen_id');
    }

    public function kelasPengganti(): HasMany
    {
        return $this->hasMany(KelasPengganti::class, 'dosen_id');
    }

    public function frsDisetujui(): HasMany
    {
        return $this->hasMany(Frs::class, 'disetujui_oleh');
    }

    public function mahasiswaBimbingan(): HasMany
    {
        return $this->hasMany(Mahasiswa::class, 'dosen_wali_id');
    }
}

