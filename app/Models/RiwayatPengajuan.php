<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPengajuan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_pengajuan';

    protected $fillable = [
        'nasabah_id',
        'nominal_pengajuan',
        'tanggal_pencairan',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pencairan' => 'date',
        'nominal_pengajuan' => 'decimal:2',
    ];

    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class, 'nasabah_id');
    }
}