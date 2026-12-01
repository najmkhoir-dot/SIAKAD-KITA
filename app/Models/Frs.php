<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Frs extends Model
{
    protected $table = 'frs';

    protected $fillable = [
        'mahasiswa_id',
        'periode_akademik_id',
        'total_sks',
        'status',
        'catatan_penolakan',
        'disetujui_oleh',
        'tanggal_pengajuan',
        'tanggal_persetujuan',
    ];

    protected $casts = [
        'total_sks' => 'integer',
        'tanggal_pengajuan' => 'datetime',
        'tanggal_persetujuan' => 'datetime',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function periodeAkademik(): BelongsTo
    {
        return $this->belongsTo(PeriodeAkademik::class, 'periode_akademik_id');
    }

    public function dosenPenyetuju(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'disetujui_oleh');
    }

    public function frsDetail(): HasMany
    {
        return $this->hasMany(FrsDetail::class, 'frs_id');
    }
}
