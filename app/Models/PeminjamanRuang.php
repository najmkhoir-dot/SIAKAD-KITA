<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeminjamanRuang extends Model
{
    protected $table = 'peminjaman_ruang';

    protected $fillable = [
        'ruang_id',
        'user_id',
        'disetujui_oleh',
        'tanggal_peminjaman',
        'jam_mulai',
        'jam_selesai',
        'keperluan',
        'jumlah_peserta',
        'status',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal_peminjaman' => 'date',
        'jumlah_peserta' => 'integer',
    ];

    public function ruang(): BelongsTo
    {
        return $this->belongsTo(Ruang::class, 'ruang_id');
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function adminPenyetuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }
}
