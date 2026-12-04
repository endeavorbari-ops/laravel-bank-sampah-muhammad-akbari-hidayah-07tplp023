<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailSetoran extends Model
{
    protected $fillable = [
        'setoran_id',
        'jenis_sampah_id',
        'berat',
        'harga_satuan',
        'subtotal',
    ];

    protected $casts = [
        'berat' => 'decimal:2',
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function setoran(): BelongsTo
    {
        return $this->belongsTo(Setoran::class);
    }

    public function jenisSampah(): BelongsTo
    {
        return $this->belongsTo(JenisSampah::class);
    }
}