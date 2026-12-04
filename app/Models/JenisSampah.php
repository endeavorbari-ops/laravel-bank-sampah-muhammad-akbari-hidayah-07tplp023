<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisSampah extends Model
{
    protected $fillable = [
        'kode_sampah',
        'nama_sampah',
        'kategori',
        'harga_per_kg',
        'satuan',
    ];

    protected $casts = [
        'harga_per_kg' => 'decimal:2',
    ];

    public function detailSetorans(): HasMany
    {
        return $this->hasMany(DetailSetoran::class);
    }
}