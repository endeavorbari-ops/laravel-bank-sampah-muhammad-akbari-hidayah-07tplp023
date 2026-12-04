<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penarikan extends Model
{
    protected $fillable = [
        'kode_penarikan',
        'nasabah_id',
        'petugas_id',
        'tanggal_pengajuan',
        'tanggal_diproses',
        'jumlah_tarik',
        'metode',
        'no_rekening',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_diproses' => 'date',
        'jumlah_tarik' => 'decimal:2',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nasabah_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}