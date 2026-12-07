<?php

namespace App\Http\Controllers;

use App\Imports\NasabahImport;
use App\Imports\JumlahPengajuanImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Kelompok;
use App\Models\Nasabah;
use Illuminate\Http\Request;
use App\Models\RiwayatPengajuan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class NasabahController extends Controller
{
    public function index(Request $request)
{
    $query = Nasabah::with([
        'kelompok',
        'riwayatPengajuan' => function ($q) {
            $q->orderByDesc('tanggal_pencairan');
        }
    ])->select([
        'id',
        'no_nasabah',
        'nik',
        'nama',
        'pekerjaan',
        'ahli_waris',
        'alamat',
        'desa',
        'kelompok_id',
        'tanggal_pencairan',
        'jumlah_pengajuan',
    ]);

    // SEARCH
    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->where('nama', 'like', "%{$search}%")
                ->orWhere('nik', 'like', "%{$search}%")
                ->orWhere('no_nasabah', 'like', "%{$search}%");
        });
    }

    // FILTER DESA
    if ($request->filled('desa')) {
        $query->where('desa', $request->desa);
    }

    // PAGINATION
    $nasabah = $query
        ->orderBy('id', 'asc')
        ->paginate(25)
        ->withQueryString();

    // DAFTAR DESA
    $desa = Nasabah::query()
        ->whereNotNull('desa')
        ->where('desa', '!=', '')
        ->distinct()
        ->orderBy('desa')
        ->pluck('desa');

    return view('nasabah.index', compact('nasabah', 'desa'));
}

    public function create()
    {
        $kelompok = Kelompok::orderBy('nama_kelompok')->get();

        return view('nasabah.create', compact('kelompok'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'no_nasabah' => 'required|string|max:50|unique:nasabah,no_nasabah',
        'nik' => 'required|digits:16|unique:nasabah,nik',
        'nama' => 'required|string|max:255',
        'ahli_waris' => 'nullable|string|max:255',
        'alamat' => 'nullable|string',
        'desa' => 'nullable|string|max:100',
        'pekerjaan' => 'nullable|string|max:100',
        'kelompok_id' => 'nullable|exists:kelompok,id',

        // Data riwayat pengajuan
        'nominal_pengajuan' => 'nullable|numeric|min:0',
        'tanggal_pencairan' => 'required_with:nominal_pengajuan|nullable|date',
    ]);

    DB::transaction(function () use ($validated) {

        // Pisahkan data nasabah dan data riwayat
        $dataNasabah = collect($validated)
            ->except([
                'nominal_pengajuan',
                'tanggal_pencairan',
            ])
            ->toArray();

        // Simpan identitas nasabah
        $nasabah = Nasabah::create($dataNasabah);

        // Simpan riwayat jika nominal pengajuan diisi
        if (!empty($validated['nominal_pengajuan'])) {

            RiwayatPengajuan::create([
                'nasabah_id' => $nasabah->id,
                'nominal_pengajuan' => $validated['nominal_pengajuan'],
                'tanggal_pencairan' => $validated['tanggal_pencairan'],
            ]);
        }
    });

    return redirect()
        ->route('admin.nasabah.index')
        ->with('success', 'Data nasabah dan riwayat pengajuan berhasil ditambahkan.');
}

    public function show(Nasabah $nasabah)
    {
        $nasabah->load('kelompok');

        return view('nasabah.show', compact('nasabah'));
    }

    public function edit(Nasabah $nasabah)
    {
        $kelompok = Kelompok::orderBy('nama_kelompok')->get();

        return view('nasabah.edit', compact('nasabah', 'kelompok'));
    }

    public function update(Request $request, Nasabah $nasabah)
    {
        $validated = $request->validate([
            'no_nasabah' => [
                'required',
                'string',
                'max:50',
                Rule::unique('nasabah', 'no_nasabah')
                    ->ignore($nasabah->id),
            ],

            'nik' => [
                'required',
                'digits:16',
                Rule::unique('nasabah', 'nik')
                    ->ignore($nasabah->id),
            ],

            'nama' => 'required|string|max:255',
            'ahli_waris' => 'nullable|string|max:255',
            'tanggal_pencairan' => 'nullable|date',
            'alamat' => 'nullable|string',
            'desa' => 'nullable|string|max:100',
            'pekerjaan' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
            'kelompok_id' => 'nullable|exists:kelompok,id',
            'jumlah_pengajuan' => 'nullable|numeric|min:0',
        ]);

        $nasabah->update($validated);

        return redirect()
            ->route('admin.nasabah.index')
            ->with('success', 'Data nasabah berhasil diperbarui.');
    }

    public function destroy(Nasabah $nasabah)
    {
        $nasabah->delete();

        return redirect()
            ->route('admin.nasabah.index')
            ->with('success', 'Data nasabah berhasil dihapus.');
    }

    // IMPORT DATA NASABAH
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'Silakan pilih file terlebih dahulu.',
            'file.mimes' => 'File harus berformat Excel atau CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        Excel::import(new NasabahImport, $request->file('file'));

        return redirect()
            ->route('admin.nasabah.index')
            ->with('success', 'Data nasabah berhasil diimport.');
    }

    // SINKRONISASI KELOMPOK
    public function sinkronisasiKelompok()
    {
        $nasabahList = Nasabah::whereNotNull('nama_kelompok')
            ->where('nama_kelompok', '!=', '')
            ->get();

        foreach ($nasabahList as $nasabah) {
            $namaKelompok = trim($nasabah->nama_kelompok);

            $kelompok = Kelompok::whereRaw(
                'LOWER(TRIM(nama_kelompok)) = ?',
                [strtolower($namaKelompok)]
            )->first();

            if (!$kelompok) {
                $kelompok = Kelompok::create([
                    'nama_kelompok' => $namaKelompok,
                    'desa' => $nasabah->desa,
                    'jumlah_anggota' => 0,
                ]);
            }

            $nasabah->update([
                'kelompok_id' => $kelompok->id,
            ]);
        }

        // HITUNG ULANG ANGGOTA
        $kelompokList = Kelompok::all();

        foreach ($kelompokList as $kelompok) {
            $jumlah = Nasabah::where(
                'kelompok_id',
                $kelompok->id
            )->count();

            $kelompok->update([
                'jumlah_anggota' => $jumlah,
            ]);
        }

        return redirect()
            ->route('admin.kelompok.index')
            ->with('success', 'Data kelompok berhasil disinkronisasi otomatis.');
    }

    // IMPORT JUMLAH PENGAJUAN
    public function importJumlahPengajuan(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        $import = new JumlahPengajuanImport();

        Excel::import($import, $request->file('file'));

        return redirect()
            ->route('admin.nasabah.index')
            ->with(
                'success',
                'Import berhasil! ' .
                $import->berhasil . ' data jumlah pengajuan diperbarui. ' .
                $import->tidakDitemukan . ' nomor nasabah tidak ditemukan.'
            );
    }
}
