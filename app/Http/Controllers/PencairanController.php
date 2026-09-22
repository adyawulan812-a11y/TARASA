<?php

namespace App\Http\Controllers;

use App\Models\Pencairan;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PencairanController extends Controller
{
  public function index(Request $request)
{
    $pencairan = Pencairan::with([
            'pengajuan.nasabah'
        ])
        ->when($request->search, function ($query, $search) {

            $query->where(function ($q) use ($search) {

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

        })
        ->when($request->tahun, function ($query, $tahun) {

            $query->whereYear('tanggal_pencairan', $tahun);

        })
        ->latest('tanggal_pencairan')
        ->get();

    return view('pencairan.index', compact('pencairan'));
}

    public function create()
    {
        $pengajuan = Pengajuan::with('nasabah')
            ->where('status', 'Disetujui')
            ->whereDoesntHave('pencairan')
            ->orderBy('tanggal_pengajuan', 'desc')
            ->get();

        return view('pencairan.create', compact('pengajuan'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([

            'pengajuan_id' => [
                'required',
                'exists:pengajuan,id',
                Rule::unique('pencairan', 'pengajuan_id'),
            ],

            'nomor_pencairan' => [
                'required',
                'string',
                'max:100',
                'unique:pencairan,nomor_pencairan',
            ],

            'tanggal_pencairan' => [
                'required',
                'date',
            ],

            'jumlah_pencairan' => [
                'required',
                'numeric',
                'min:0',
            ],

            'metode' => [
                'nullable',
                'string',
                'max:50',
            ],

            'keterangan' => [
                'nullable',
                'string',
            ],

        ]);


        $pengajuan = Pengajuan::findOrFail(
            $validated['pengajuan_id']
        );


        if ($pengajuan->status !== 'Disetujui') {

            return back()
                ->withErrors([
                    'pengajuan_id' =>
                        'Pengajuan harus berstatus Disetujui sebelum dicairkan.',
                ])
                ->withInput();

        }


        $pencairan = Pencairan::create($validated);


        // Otomatis ubah status pengajuan menjadi Dicairkan
        $pengajuan->update([
            'status' => 'Dicairkan'
        ]);


        return redirect()
            ->route('admin.pencairan.index')
            ->with('success', 'Data pencairan berhasil ditambahkan.');
    }


    public function show(Pencairan $pencairan)
    {
        $pencairan->load([
            'pengajuan.nasabah',
            'pengembalian'
        ]);

        return view('pencairan.show', compact('pencairan'));
    }


    public function edit(Pencairan $pencairan)
    {
        $pengajuan = Pengajuan::with('nasabah')
            ->where(function ($query) use ($pencairan) {

                $query->where('status', 'Disetujui')
                    ->orWhere('id', $pencairan->pengajuan_id);

            })
            ->orderBy('tanggal_pengajuan', 'desc')
            ->get();

        return view('pencairan.edit', compact(
            'pencairan',
            'pengajuan'
        ));
    }


    public function update(
        Request $request,
        Pencairan $pencairan
    ) {

        $validated = $request->validate([

            'pengajuan_id' => [
                'required',
                'exists:pengajuan,id',
                Rule::unique('pencairan', 'pengajuan_id')
                    ->ignore($pencairan->id),
            ],

            'nomor_pencairan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('pencairan', 'nomor_pencairan')
                    ->ignore($pencairan->id),
            ],

            'tanggal_pencairan' => [
                'required',
                'date',
            ],

            'jumlah_pencairan' => [
                'required',
                'numeric',
                'min:0',
            ],

            'metode' => [
                'nullable',
                'string',
                'max:50',
            ],

            'keterangan' => [
                'nullable',
                'string',
            ],

        ]);


        $pencairan->update($validated);


        return redirect()
            ->route('admin.pencairan.index')
            ->with('success', 'Data pencairan berhasil diperbarui.');
    }


    public function destroy(Pencairan $pencairan)
    {
        $pengajuan = $pencairan->pengajuan;


        $pencairan->delete();


        // Kembalikan status pengajuan
        if ($pengajuan) {

            $pengajuan->update([
                'status' => 'Disetujui'
            ]);

        }


        return redirect()
            ->route('admin.pencairan.index')
            ->with('success', 'Data pencairan berhasil dihapus.');
    }
}