<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pencairan extends Model
{
    use HasFactory;

    protected $table = 'pencairan';

    protected $fillable = [
        'pengajuan_id',
        'nasabah',
        'nomor_pencairan',
        'tanggal_pencairan',
        'jumlah_pencairan',
        'metode',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pencairan' => 'date',
        'jumlah_pencairan' => 'decimal:2',
    ];

    // public function pengajuan()
    // {
    //     return $this->belongsTo(Pengajuan::class);
    // }

    public function pengembalian()
    {
        return $this->hasMany(Pengembalian::class);
    }

    public function pengajuan()
{
    return $this->belongsTo(Pengajuan::class, 'pengajuan_id');
}

    public function angsuran()
    {
        return $this->hasMany(Angsuran::class, 'pencairan_id');
    }
}