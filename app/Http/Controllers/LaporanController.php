<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\Pengajuan;
use App\Models\Pencairan;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->tahun;

        $nasabah = Nasabah::with([
            'pengajuan' => function ($query) use ($tahun) {

                if ($tahun) {
                    $query->whereYear('tanggal_pengajuan', $tahun);
                }

                $query->with([
                    'pencairan.pengembalian'
                ]);
            }
        ])
        ->when($tahun, function ($query) use ($tahun) {

            $query->whereHas('pengajuan', function ($q) use ($tahun) {
                $q->whereYear('tanggal_pengajuan', $tahun);
            });

        })
        ->orderBy('nama')
        ->get();


        $totalNasabah = $nasabah->count();


        $totalPengajuan = $nasabah->sum(function ($item) {
            return $item->pengajuan->sum('jumlah_pengajuan');
        });


        $totalPencairan = $nasabah->sum(function ($item) {

            return $item->pengajuan->sum(function ($pengajuan) {

                return $pengajuan->pencairan?->jumlah_pencairan ?? 0;

            });

        });


        $totalPengembalian = $nasabah->sum(function ($item) {

            return $item->pengajuan->sum(function ($pengajuan) {

                if (!$pengajuan->pencairan) {
                    return 0;
                }

                return $pengajuan->pencairan
                    ->pengembalian
                    ->sum('jumlah_bayar');

            });

        });


        $totalSisa = $totalPencairan - $totalPengembalian;


        return view('laporan.index', compact(
            'nasabah',
            'tahun',
            'totalNasabah',
            'totalPengajuan',
            'totalPencairan',
            'totalPengembalian',
            'totalSisa'
        ));
    }


    public function show(Request $request, Nasabah $nasabah)
    {
        $tahun = $request->tahun;

        $nasabah->load([
            'pengajuan' => function ($query) use ($tahun) {

                if ($tahun) {
                    $query->whereYear('tanggal_pengajuan', $tahun);
                }

                $query->with([
                    'pencairan.pengembalian'
                ]);
            }
        ]);


        return view('laporan.show', compact(
            'nasabah',
            'tahun'
        ));
    }


    public function print(Request $request)
    {
        $tahun = $request->tahun;

        $nasabah = Nasabah::with([
            'pengajuan' => function ($query) use ($tahun) {

                if ($tahun) {
                    $query->whereYear('tanggal_pengajuan', $tahun);
                }

                $query->with([
                    'pencairan.pengembalian'
                ]);
            }
        ])
        ->when($tahun, function ($query) use ($tahun) {

            $query->whereHas('pengajuan', function ($q) use ($tahun) {
                $q->whereYear('tanggal_pengajuan', $tahun);
            });

        })
        ->orderBy('nama')
        ->get();


        $totalNasabah = $nasabah->count();

        $totalPengajuan = $nasabah->sum(function ($item) {
            return $item->pengajuan->sum('jumlah_pengajuan');
        });

        $totalPencairan = $nasabah->sum(function ($item) {

            return $item->pengajuan->sum(function ($pengajuan) {
                return $pengajuan->pencairan?->jumlah_pencairan ?? 0;
            });

        });

        $totalPengembalian = $nasabah->sum(function ($item) {

            return $item->pengajuan->sum(function ($pengajuan) {

                if (!$pengajuan->pencairan) {
                    return 0;
                }

                return $pengajuan->pencairan
                    ->pengembalian
                    ->sum('jumlah_bayar');

            });

        });

        $totalSisa = $totalPencairan - $totalPengembalian;


        return view('laporan.print', compact(
            'nasabah',
            'tahun',
            'totalNasabah',
            'totalPengajuan',
            'totalPencairan',
            'totalPengembalian',
            'totalSisa'
        ));
    }
}