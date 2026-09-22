<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Pencairan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $pengembalian = Pengembalian::with([
            'pencairan.pengajuan.nasabah'
        ])
        ->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {

                $q->where('nomor_pembayaran', 'like', "%{$search}%")

                    ->orWhereHas('pencairan', function ($q) use ($search) {

                        $q->where('nomor_pencairan', 'like', "%{$search}%")

                            ->orWhereHas('pengajuan', function ($q) use ($search) {

                                $q->where('nomor_pengajuan', 'like', "%{$search}%")

                                    ->orWhereHas('nasabah', function ($q) use ($search) {
                                        $q->where('nama', 'like', "%{$search}%")
                                            ->orWhere('nik', 'like', "%{$search}%")
                                            ->orWhere('no_nasabah', 'like', "%{$search}%");
                                    });

                            });

                    });

            });
        })
        ->when($request->tahun, function ($query, $tahun) {
            $query->whereYear('tanggal_pembayaran', $tahun);
        })
        ->latest('tanggal_pembayaran')
        ->paginate(10)
        ->withQueryString();

        return view('pengembalian.index', compact('pengembalian'));
    }


    public function create()
    {
        $pencairan = Pencairan::with([
            'pengajuan.nasabah',
            'pengembalian'
        ])
        ->orderBy('tanggal_pencairan', 'desc')
        ->get();

        return view('pengembalian.create', compact('pencairan'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'pencairan_id' => [
                'required',
                'exists:pencairan,id',
            ],

            'nomor_pembayaran' => [
                'required',
                'string',
                'max:100',
                'unique:pengembalian,nomor_pembayaran',
            ],

            'tanggal_pembayaran' => [
                'required',
                'date',
            ],

            'jumlah_bayar' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'keterangan' => [
                'nullable',
                'string',
            ],
        ]);

        $pencairan = Pencairan::with('pengembalian')
            ->findOrFail($validated['pencairan_id']);

        $totalBayar = $pencairan->pengembalian->sum('jumlah_bayar');

        $sisa = $pencairan->jumlah_pencairan - $totalBayar;

        if ($validated['jumlah_bayar'] > $sisa) {
            return back()
                ->withErrors([
                    'jumlah_bayar' =>
                        'Jumlah pembayaran melebihi sisa tagihan. Sisa yang dapat dibayar: Rp '
                        . number_format($sisa, 0, ',', '.'),
                ])
                ->withInput();
        }

        Pengembalian::create($validated);

        return redirect()
            ->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian berhasil ditambahkan.');
    }


    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load([
            'pencairan.pengajuan.nasabah'
        ]);

        return view('pengembalian.show', compact('pengembalian'));
    }


    public function edit(Pengembalian $pengembalian)
    {
        $pencairan = Pencairan::with([
            'pengajuan.nasabah',
            'pengembalian'
        ])
        ->orderBy('tanggal_pencairan', 'desc')
        ->get();

        return view('pengembalian.edit', compact(
            'pengembalian',
            'pencairan'
        ));
    }


    public function update(Request $request, Pengembalian $pengembalian)
    {
        $validated = $request->validate([
            'pencairan_id' => [
                'required',
                'exists:pencairan,id',
            ],

            'nomor_pembayaran' => [
                'required',
                'string',
                'max:100',
                Rule::unique('pengembalian', 'nomor_pembayaran')
                    ->ignore($pengembalian->id),
            ],

            'tanggal_pembayaran' => [
                'required',
                'date',
            ],

            'jumlah_bayar' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'keterangan' => [
                'nullable',
                'string',
            ],
        ]);

        $pencairan = Pencairan::with('pengembalian')
            ->findOrFail($validated['pencairan_id']);

        $totalBayar = $pencairan->pengembalian
            ->where('id', '!=', $pengembalian->id)
            ->sum('jumlah_bayar');

        $sisa = $pencairan->jumlah_pencairan - $totalBayar;

        if ($validated['jumlah_bayar'] > $sisa) {
            return back()
                ->withErrors([
                    'jumlah_bayar' =>
                        'Jumlah pembayaran melebihi sisa tagihan. Sisa yang dapat dibayar: Rp '
                        . number_format($sisa, 0, ',', '.'),
                ])
                ->withInput();
        }

        $pengembalian->update($validated);

        return redirect()
            ->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian berhasil diperbarui.');
    }


    public function destroy(Pengembalian $pengembalian)
    {
        $pengembalian->delete();

        return redirect()
            ->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian berhasil dihapus.');
    }
}