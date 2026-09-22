<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Angsuran extends Model
{
    protected $table = 'angsuran';

    protected $fillable = [
        'pencairan_id',
        'angsuran_ke',
        'tanggal_jatuh_tempo',
        'pokok',
        'jasa',
        'jumlah_angsuran',
        'status',
        'tanggal_bayar',
    ];

    protected $casts = [
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_bayar' => 'date',
        'pokok' => 'decimal:2',
        'jasa' => 'decimal:2',
        'jumlah_angsuran' => 'decimal:2',
    ];

    public function pencairan()
    {
        return $this->belongsTo(Pencairan::class, 'pencairan_id');
    }
}