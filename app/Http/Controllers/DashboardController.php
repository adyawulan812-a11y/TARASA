<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // TOTAL NASABAH
        $totalNasabah = Nasabah::count();

        // NASABAH AKTIF
        $nasabahAktif = Nasabah::where('status', 'Aktif')->count();

        // TOTAL PENGAJUAN
        $totalPengajuan = Pengajuan::count();


        // ==============================
        // PENGAJUAN TERBARU
        // ==============================

        $pengajuanTerbaru = Pengajuan::with('nasabah')
            ->latest('tanggal_pengajuan')
            ->take(5)
            ->get();


        // ==============================
        // GRAFIK PENGAJUAN PER BULAN
        // ==============================

        $dataBulanan = Pengajuan::select(
                DB::raw('MONTH(tanggal_pengajuan) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->whereNotNull('tanggal_pengajuan')
            ->whereYear(
                'tanggal_pengajuan',
                now()->year
            )
            ->groupBy(
                DB::raw('MONTH(tanggal_pengajuan)')
            )
            ->orderBy(
                DB::raw('MONTH(tanggal_pengajuan)')
            )
            ->pluck('total', 'bulan');


        $namaBulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];


        $bulanPengajuan = [];
        $jumlahPengajuanBulan = [];


        foreach ($namaBulan as $nomor => $nama) {

            $bulanPengajuan[] = $nama;

            $jumlahPengajuanBulan[] =
                $dataBulanan[$nomor] ?? 0;

        }


        // ==============================
        // GRAFIK STATUS PENGAJUAN
        // ==============================

        $statusPengajuan = Pengajuan::select(
                'status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('status')
            ->pluck('total', 'status');


        return view('dashboard.index', compact(
            'totalNasabah',
            'nasabahAktif',
            'totalPengajuan',
            'pengajuanTerbaru',
            'bulanPengajuan',
            'jumlahPengajuanBulan',
            'statusPengajuan'
        ));
    }
}