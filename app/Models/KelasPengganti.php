<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KelasPengganti extends Model
{
    protected $table = 'kelas_pengganti';

    protected $fillable = [
        'jadwal_id',
        'dosen_id',
        'ruang_id',
        'tanggal_pengganti',
        'jam_mulai',
        'jam_selesai',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pengganti' => 'date',
    ];

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function ruang(): BelongsTo
    {
        return $this->belongsTo(Ruang::class, 'ruang_id');
    }
}
