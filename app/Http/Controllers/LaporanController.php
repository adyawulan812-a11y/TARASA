<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Nasabah;
use App\Models\Kelompok;

class LaporanController extends Controller
{
    /**
     * HALAMAN UTAMA LAPORAN
     */
    public function index()
    {
        // DATA NASABAH BESERTA RIWAYAT PENGAJUAN
        $nasabah = Nasabah::with([
                'kelompok',
                'riwayatPengajuan' => function ($query) {
                    $query->orderBy('tanggal_pencairan', 'desc');
                }
            ])
            ->orderBy('id', 'asc')
            ->paginate(25, ['*'], 'nasabah_page')
            ->withQueryString();

        // DATA KELOMPOK BESERTA ANGGOTA DAN RIWAYAT PENGAJUAN
        $kelompok = Kelompok::with([
                'nasabah.riwayatPengajuan'
            ])
            ->withCount('nasabah')
            ->orderBy('nama_kelompok')
            ->paginate(10, ['*'], 'kelompok_page')
            ->withQueryString();

        // TOTAL DATA
        $totalNasabah = Nasabah::count();
        $totalKelompok = Kelompok::count();

        // TOTAL SELURUH DANA PENGAJUAN
        $totalDanaDiajukan = DB::table('riwayat_pengajuan')
            ->sum('nominal_pengajuan');

        // TAHUN YANG TERSEDIA BERDASARKAN TANGGAL PENCAIRAN
        $tahunTersedia = DB::table('riwayat_pengajuan')
            ->whereNotNull('tanggal_pencairan')
            ->selectRaw('YEAR(tanggal_pencairan) AS tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->map(function ($tahun) {
                return (int) $tahun;
            });

        return view('laporan.index', compact(
            'nasabah',
            'kelompok',
            'totalNasabah',
            'totalKelompok',
            'totalDanaDiajukan',
            'tahunTersedia'
        ));
    }

    /**
     * DETAIL NASABAH
     */
    public function show(Nasabah $nasabah)
    {
        $nasabah->load([
            'kelompok',
            'riwayatPengajuan' => function ($query) {
                $query->orderBy('tanggal_pencairan', 'desc');
            }
        ]);

        return view('laporan.show', compact('nasabah'));
    }

    /**
     * CETAK LAPORAN BERDASARKAN TAHUN PENCAIRAN
     */
    public function print(Request $request)
    {
        // VALIDASI TAHUN
        $request->validate([
            'tahun' => [
                'required',
                'integer',
                'min:1900',
                'max:2100',
            ],
        ]);

        $tahun = (int) $request->tahun;

        // AMBIL NASABAH YANG MEMILIKI RIWAYAT PENCAIRAN PADA TAHUN TERPILIH
        $nasabah = Nasabah::with([
                'kelompok:id,nama_kelompok',
                'riwayatPengajuan' => function ($query) use ($tahun) {
                    $query->whereYear('tanggal_pencairan', $tahun)
                        ->orderBy('tanggal_pencairan', 'asc');
                }
            ])
            ->whereHas('riwayatPengajuan', function ($query) use ($tahun) {
                $query->whereNotNull('tanggal_pencairan')
                    ->whereYear('tanggal_pencairan', $tahun);
            })
            ->orderBy('id', 'asc')
            ->get();

        // AMBIL ID KELOMPOK DARI NASABAH YANG MEMILIKI RIWAYAT
        $kelompokIds = $nasabah
            ->pluck('kelompok_id')
            ->filter()
            ->unique()
            ->values();

        // DATA KELOMPOK BESERTA ANGGOTA DAN RIWAYAT TAHUN TERPILIH
        $kelompok = Kelompok::whereIn('id', $kelompokIds)
            ->with([
                'nasabah' => function ($query) use ($tahun) {
                    $query->whereHas('riwayatPengajuan', function ($riwayat) use ($tahun) {
                        $riwayat->whereNotNull('tanggal_pencairan')
                            ->whereYear('tanggal_pencairan', $tahun);
                    })
                    ->with([
                        'riwayatPengajuan' => function ($riwayat) use ($tahun) {
                            $riwayat->whereNotNull('tanggal_pencairan')
                                ->whereYear('tanggal_pencairan', $tahun)
                                ->orderBy('tanggal_pencairan', 'asc');
                        }
                    ]);
                }
            ])
            ->select([
                'id',
                'nama_kelompok',
                'desa',
            ])
            ->orderBy('nama_kelompok', 'asc')
            ->get();

        // STATISTIK LAPORAN BERDASARKAN TAHUN
        $totalNasabah = $nasabah->count();
        $totalKelompok = $kelompok->count();

        // TOTAL DANA PENGAJUAN BERDASARKAN TAHUN TERPILIH
        $totalDanaDiajukan = DB::table('riwayat_pengajuan')
            ->whereNotNull('tanggal_pencairan')
            ->whereYear('tanggal_pencairan', $tahun)
            ->sum('nominal_pengajuan');

        return view('laporan.print', compact(
            'nasabah',
            'kelompok',
            'totalNasabah',
            'totalKelompok',
            'totalDanaDiajukan',
            'tahun'
        ));
    }
}
