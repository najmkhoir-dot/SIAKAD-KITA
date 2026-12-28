<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanBimbingan extends Model
{
    protected $table = 'pengajuan_bimbingan';

    protected $fillable = [
        'mahasiswa_id',
        'dosen_id',
        'topik',
        'keterangan',
        'tanggal_usulan',
        'jam_usulan',
        'tanggal_bimbingan',
        'jam_mulai',
        'jam_selesai',
        'status',
        'catatan_dosen',
    ];

    protected $casts = [
        'tanggal_usulan' => 'date',
        'tanggal_bimbingan' => 'date',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }
}
