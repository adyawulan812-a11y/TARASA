<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalian';

    protected $fillable = [
        'pencairan_id',
        'nomor_pembayaran',
        'tanggal_pembayaran',
        'jumlah_bayar',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pembayaran' => 'date',
        'jumlah_bayar' => 'decimal:2',
    ];

    public function pencairan()
    {
        return $this->belongsTo(Pencairan::class);
    }
}