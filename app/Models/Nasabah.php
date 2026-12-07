<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nasabah extends Model
{
    use HasFactory;

    protected $table = 'nasabah';

    protected $fillable = [
        'no_nasabah',
        'nik',
        'nama',
        'ahli_waris',
        'alamat',
        'desa',
        'no_hp',
        'pekerjaan',
        'keterangan',
        'kelompok_id',
        'jumlah_pengajuan',
        'tanggal_pencairan',
    ];

    protected $casts = [
        'tanggal_pencairan' => 'date',
    ];

    public function kelompok()
    {
        return $this->belongsTo(Kelompok::class, 'kelompok_id');
    }

    public function riwayatPengajuan()
{
    return $this->hasMany(
        RiwayatPengajuan::class,
        'nasabah_id'
    );
}
}
