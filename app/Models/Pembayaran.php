<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'tagihan_id',
        'kode_transaksi',
        'ref_bank',
        'nominal_bayar',
        'metode_pembayaran',
        'status',
        'tanggal_pembayaran',
        'keterangan',
    ];

    protected $casts = [
        'nominal_bayar' => 'decimal:2',
        'tanggal_pembayaran' => 'datetime',
    ];

    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class, 'tagihan_id');
    }
}
