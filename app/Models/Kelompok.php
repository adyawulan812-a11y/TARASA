<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelompok extends Model
{
    use HasFactory;

    protected $table = 'kelompok';

    protected $fillable = [
        'nama_kelompok',
        'desa',
        'jumlah_anggota',
    ];

    public function nasabah()
    {
        return $this->hasMany(
            Nasabah::class,
            'kelompok_id'
        );
    }
}