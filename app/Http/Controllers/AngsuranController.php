<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\Pencairan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AngsuranController extends Controller
{
    /**
     * Menampilkan daftar angsuran
     */
    public function index($pencairan_id)
    {
        $pencairan = Pencairan::with([
            'pengajuan.nasabah'
        ])->findOrFail($pencairan_id);

        $angsuran = Angsuran::where('pencairan_id', $pencairan_id)
            ->orderBy('angsuran_ke')
            ->get();

        return view('angsuran.index', compact(
            'pencairan',
            'angsuran'
        ));
    }


    /**
     * Generate jadwal angsuran
     */
    public function generate($pencairan_id)
    {
        $pencairan = Pencairan::findOrFail($pencairan_id);

        // Hapus jadwal lama jika ada
        Angsuran::where('pencairan_id', $pencairan_id)->delete();

        // =========================
        // DATA PINJAMAN
        // =========================

        $pokokTotal = $pencairan->jumlah_pencairan;

        $jumlahBulan = 12;

        // Jasa 1,5% per bulan
        $persentaseJasa = 1.5 / 100;

        $jasaBulanan = $pokokTotal * $persentaseJasa;

        // Pokok bulanan
        $pokokBulanan = floor($pokokTotal / $jumlahBulan);

        // =========================
        // TANGGAL AWAL
        // =========================

        $tanggalAwal = Carbon::parse(
            $pencairan->tanggal_pencairan
        );

        // =========================
        // GENERATE 12 BULAN
        // =========================

        for ($i = 1; $i <= $jumlahBulan; $i++) {

            if ($i < $jumlahBulan) {

                $pokok = $pokokBulanan;

            } else {

                // Sisa pokok di bulan terakhir
                $pokok = $pokokTotal
                    - ($pokokBulanan * ($jumlahBulan - 1));
            }

            $jumlahAngsuran = $pokok + $jasaBulanan;

            $tanggalJatuhTempo = $tanggalAwal
                ->copy()
                ->addMonths($i);

            Angsuran::create([
                'pencairan_id' => $pencairan_id,
                'angsuran_ke' => $i,
                'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
                'pokok' => $pokok,
                'jasa' => $jasaBulanan,
                'jumlah_angsuran' => $jumlahAngsuran,
                'status' => 'Belum Bayar',
                'tanggal_bayar' => null,
            ]);
        }

        return redirect()
            ->route('admin.angsuran.index', $pencairan_id)
            ->with(
                'success',
                '12 jadwal angsuran berhasil dibuat.'
            );
    }


    /**
     * Bayar angsuran
     */
    public function bayar(Request $request, $id)
    {
        $request->validate([
            'tanggal_bayar' => 'nullable|date',
        ]);

        $angsuran = Angsuran::findOrFail($id);

        $angsuran->update([
            'status' => 'Lunas',
            'tanggal_bayar' => $request->tanggal_bayar
                ?? now()->format('Y-m-d'),
        ]);

        return back()->with(
            'success',
            'Angsuran berhasil ditandai sebagai lunas.'
        );
    }

    public function edit($id)
{
    $angsuran = \App\Models\Angsuran::findOrFail($id);

    return view('angsuran.edit', compact('angsuran'));
}

public function update(Request $request, $id)
{
    $angsuran = \App\Models\Angsuran::findOrFail($id);

    $validated = $request->validate([
        'angsuran_ke' => 'required|integer|min:1',
        'tanggal_jatuh_tempo' => 'required|date',
        'pokok' => 'required|numeric|min:0',
        'jasa' => 'required|numeric|min:0',
        'jumlah_angsuran' => 'required|numeric|min:0',
        'status' => 'required|in:Belum Bayar,Lunas',
        'tanggal_bayar' => 'nullable|date',
    ]);

    $angsuran->update($validated);

    return redirect()
        ->route('angsuran.index', $angsuran->pencairan_id)
        ->with('success', 'Data angsuran berhasil diperbarui.');
}
}