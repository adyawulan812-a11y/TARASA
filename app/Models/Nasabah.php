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
        'nama_ketua',
        'ahli_waris',
        'tanggal_pencairan',
        'alamat',
        'desa',
        'no_hp',
        'pekerjaan',
        'status',
        'keterangan',
        'kelompok_id',
        'jumlah_pengajuan',
    ];

    protected $casts = [
        'tanggal_pencairan' => 'date',
    ];

    public function kelompok()
    {
        return $this->belongsTo(Kelompok::class, 'kelompok_id');
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class, 'nasabah_id');
    }
}