<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
  public function index(Request $request)
{
    $search = $request->search;
    $tahun = $request->tahun;

    $nasabah = Nasabah::with([
        'pengajuan' => function ($query) use ($tahun) {

            if ($tahun) {
                $query->whereYear('tanggal_pengajuan', $tahun);
            }

            $query->with([
                'pencairan' => function ($query) {
                    $query->with('pengembalian');
                }
            ]);

        }
    ])
    ->when($search, function ($query, $search) {

        $query->where(function ($q) use ($search) {

            $q->where('nama', 'like', "%{$search}%")
                ->orWhere('nik', 'like', "%{$search}%")
                ->orWhere('no_nasabah', 'like', "%{$search}%");

        });

    })
    ->whereHas('pengajuan', function ($query) use ($tahun) {

        if ($tahun) {
            $query->whereYear('tanggal_pengajuan', $tahun);
        }

    })
    ->orderBy('nama')
    ->get();

    return view('riwayat.index', compact(
        'nasabah',
        'tahun'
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

        return view('riwayat.show', compact(
            'nasabah',
            'tahun'
        ));
    }
}