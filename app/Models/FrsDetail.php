<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FrsDetail extends Model
{
    protected $table = 'frs_detail';

    protected $fillable = [
        'frs_id',
        'jadwal_id',
    ];

    public function frs(): BelongsTo
    {
        return $this->belongsTo(Frs::class, 'frs_id');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }
}
