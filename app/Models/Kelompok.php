<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Nasabah;

class Kelompok extends Model
{
    use HasFactory;

    protected $table = 'kelompok';

    protected $fillable = [
        'nama_kelompok',
        'desa',
        'ketua',
        'jumlah_anggota',
    ];

    public function nasabah()
    {
        return $this->hasMany(Nasabah::class, 'kelompok_id');
    }
}