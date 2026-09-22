<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use App\Imports\PengajuanImport;
use Maatwebsite\Excel\Facades\Excel;

class PengajuanController extends Controller
{
public function index(Request $request)
{
    // Tahun yang memang tersedia di data pengajuan
    $tahunPengajuan = Pengajuan::selectRaw('YEAR(tanggal_pengajuan) as tahun')
        ->whereNotNull('tanggal_pengajuan')
        ->distinct()
        ->orderByDesc('tahun')
        ->pluck('tahun');

    $query = Pengajuan::with([
        'nasabah.kelompok'
    ]);

    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where(
                'nomor_pengajuan',
                'like',
                "%{$search}%"
            )

            ->orWhereHas('nasabah', function ($q) use ($search) {

                $q->where(
                    'nama',
                    'like',
                    "%{$search}%"
                )

                ->orWhere(
                    'nik',
                    'like',
                    "%{$search}%"
                )

                ->orWhere(
                    'no_nasabah',
                    'like',
                    "%{$search}%"
                );
            });
        });
    }

    if ($request->filled('tahun')) {

        $query->whereYear(
            'tanggal_pengajuan',
            $request->tahun
        );
    }

    if ($request->filled('status')) {

        $query->where(
            'status',
            $request->status
        );
    }

    $pengajuan = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view(
        'pengajuan.index',
        compact('pengajuan', 'tahunPengajuan')
    );
}

    public function create()
    {
        $nasabah = Nasabah::where('status', 'Aktif')
            ->orderBy('nama')
            ->get();

        return view(
            'pengajuan.create',
            compact('nasabah')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nasabah_id' => 'required|exists:nasabah,id',
            'nomor_pengajuan' => 'required|unique:pengajuan,nomor_pengajuan',
            'tanggal_pengajuan' => 'required|date',
            'jumlah_pengajuan' => 'required|numeric|min:0',
            'tujuan' => 'nullable|string|max:255',
            'status' => 'required|in:Diajukan,Diproses,Disetujui,Ditolak,Dicairkan',
            'keterangan' => 'nullable|string',
        ]);

        Pengajuan::create($validated);

        return redirect()
            ->route('admin.pengajuan.index')
            ->with('success', 'Data pengajuan berhasil ditambahkan.');
    }

    public function show(Pengajuan $pengajuan)
    {
        $pengajuan->load(
            'nasabah',
            'pencairan.pengembalian'
        );

        return view(
            'pengajuan.show',
            compact('pengajuan')
        );
    }

    public function edit(Pengajuan $pengajuan)
    {
        $nasabah = Nasabah::where('status', 'Aktif')
            ->orderBy('nama')
            ->get();

        return view(
            'pengajuan.edit',
            compact('pengajuan', 'nasabah')
        );
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        $validated = $request->validate([
            'nasabah_id' => 'required|exists:nasabah,id',
            'nomor_pengajuan' =>
                'required|unique:pengajuan,nomor_pengajuan,' .
                $pengajuan->id,

            'tanggal_pengajuan' => 'required|date',
            'jumlah_pengajuan' => 'required|numeric|min:0',
            'tujuan' => 'nullable|string|max:255',
            'status' => 'required|in:Diajukan,Diproses,Disetujui,Ditolak,Dicairkan',
            'keterangan' => 'nullable|string',
        ]);

        $pengajuan->update($validated);

        return redirect()
            ->route('admin.pengajuan.index')
            ->with('success', 'Data pengajuan berhasil diperbarui.');
    }

    public function destroy(Pengajuan $pengajuan)
    {
        $pengajuan->delete();

        return redirect()
            ->route('admin.pengajuan.index')
            ->with('success', 'Data pengajuan berhasil dihapus.');
    }

    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv|max:5120',
    ], [
        'file.required' => 'Silakan pilih file Excel terlebih dahulu.',
        'file.mimes' => 'File harus berformat Excel (.xlsx, .xls, atau .csv).',
        'file.max' => 'Ukuran file maksimal 5 MB.',
    ]);


    $import = new PengajuanImport();


    Excel::import(
        $import,
        $request->file('file')
    );


    $pesan =
        $import->berhasil .
        ' data pengajuan berhasil diimport.';


    if ($import->gagal > 0) {

        $pesan .=
            ' ' .
            $import->gagal .
            ' data gagal diimport.';
    }


    if (!empty($import->pesan)) {

        $pesan .=
            ' Detail: ' .
            implode(' | ', $import->pesan);
    }


    return redirect()
        ->route('admin.pengajuan.index')
        ->with('success', $pesan);
}
}