<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan';

    protected $fillable = [
        'nasabah_id',
        'nomor_pengajuan',
        'tanggal_pengajuan',
        'jumlah_pengajuan',
        'tujuan',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'jumlah_pengajuan' => 'decimal:2',
    ];

    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class, 'nasabah_id');
    }

    public function pencairan()
    {
        return $this->hasOne(Pencairan::class, 'pengajuan_id');
    }
}