<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Setoran extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'nasabah_id',
        'petugas_id',
        'tanggal_setor',
        'total_berat',
        'total_harga',
        'catatan',
    ];

    protected $casts = [
        'tanggal_setor' => 'date',
        'total_berat' => 'decimal:2',
        'total_harga' => 'decimal:2',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nasabah_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailSetoran::class);
    }
}