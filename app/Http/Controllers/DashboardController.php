<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use App\Models\Nasabah;

class DashboardController extends Controller
{
    public function index()
    {
        // STATISTIK NASABAH
        $totalNasabah = Nasabah::count();

        // STATISTIK KELOMPOK
        $totalKelompok = Kelompok::count();

        // Rata-rata jumlah nasabah dalam setiap kelompok
        $rataRataAnggota = $totalKelompok > 0
            ? round($totalNasabah / $totalKelompok, 1)
            : 0;

        // JUMLAH NASABAH & PENGAJUAN PER KELOMPOK
        $dataKelompok = Kelompok::withCount('nasabah')
            ->withSum('nasabah', 'jumlah_pengajuan')
            ->orderByDesc('nasabah_count')
            ->get();

        $namaKelompok = $dataKelompok
            ->pluck('nama_kelompok')
            ->values();

        $jumlahNasabahKelompok = $dataKelompok
            ->pluck('nasabah_count')
            ->values();

        // KELOMPOK DENGAN NASABAH TERBANYAK
        $kelompokTerbanyak = $dataKelompok->first();

        // NASABAH TERBARU (TAHUN BERJALAN)
        $nasabahTerbaru = Nasabah::with('kelompok')
            ->whereYear('tanggal_pencairan', now()->year)
            ->orderByDesc('tanggal_pencairan')
            ->take(5)
            ->get();

        // RETURN DASHBOARD
        return view('dashboard.index', compact(
            'totalNasabah',
            'totalKelompok',
            'rataRataAnggota',
            'namaKelompok',
            'jumlahNasabahKelompok',
            'kelompokTerbanyak',
            'nasabahTerbaru'
        ));
    }
}
