<?php

namespace App\Http\Controllers;
use App\Imports\NasabahImport;
use App\Imports\JumlahPengajuanImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Kelompok;
use App\Models\Nasabah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NasabahController extends Controller
{
 public function index(Request $request)
{
   $query = Nasabah::with([
    'kelompok',
    'pengajuan.pencairan',
    // 'pencairanTerakhir'   // ← tambahin ini
])->withCount('pengajuan');

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('nama', 'like', "%{$search}%")
                ->orWhere('nik', 'like', "%{$search}%")
                ->orWhere('no_nasabah', 'like', "%{$search}%");
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('desa')) {
        $query->where('desa', $request->desa);
    }

    $nasabah = $query
        ->orderBy('id', 'asc')
        ->get();

    $desa = Nasabah::whereNotNull('desa')
        ->distinct()
        ->orderBy('desa')
        ->pluck('desa');

    return view('nasabah.index', compact(
        'nasabah',
        'desa'
    ));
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
            'nik' => 'required|string|max:30|unique:nasabah,nik',
            'nama' => 'required|string|max:255',
            'nama_ketua' => 'required|string|max:255',
            'ahli_waris' => 'required|string|max:255',
            'tanggal_pengajuan' => 'required|date',
            'alamat' => 'nullable|string',
            'desa' => 'nullable|string|max:100',
            'pekerjaan' => 'nullable|string|max:100',
            'status' => 'required|in:Aktif,Tidak Aktif',
            'keterangan' => 'nullable|string',
            'kelompok_id' => 'nullable|exists:kelompok,id',
           'jumlah_pengajuan' => 'required|numeric|min:0',
        ]);    

        Nasabah::create($validated);

        return redirect()
            ->route('admin.nasabah.index')
            ->with('success', 'Data nasabah berhasil ditambahkan.');
    }

    public function show(Nasabah $nasabah)
    {
        $nasabah->load(
            'pengajuan.pencairan.pengembalian'
        );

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
                'string',
                'max:30',
                Rule::unique('nasabah', 'nik')
                    ->ignore($nasabah->id),
            ],

            'nama' => 'required|string|max:255',
            'nama_ketua' => 'required|string|max:255',
            'ahli_waris' => 'required|string|max:255',
         'tanggal_pengajuan' => 'required|date',
            'alamat' => 'nullable|string',
            'desa' => 'nullable|string|max:100',
            'pekerjaan' => 'nullable|string|max:100',
            'status' => 'required|in:Aktif,Tidak Aktif',
            'keterangan' => 'nullable|string',
            'kelompok_id' => 'nullable|exists:kelompok,id',
           'jumlah_pengajuan' => 'required|numeric|min:0',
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

//     public function kelompok()
// {
//     return $this->belongsTo(Kelompok::class, 'kelompok_id');
// }
   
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

public function sinkronisasiKelompok()
{
    $nasabahList = Nasabah::whereNotNull('nama_kelompok')
        ->where('nama_kelompok', '!=', '')
        ->get();

    foreach ($nasabahList as $nasabah) {

        $namaKelompok = trim($nasabah->nama_kelompok);

        // Cari kelompok berdasarkan nama
        $kelompok = Kelompok::whereRaw(
            'LOWER(TRIM(nama_kelompok)) = ?',
            [strtolower($namaKelompok)]
        )->first();

        // Kalau belum ada, otomatis buat
        if (!$kelompok) {
            $kelompok = Kelompok::create([
                'nama_kelompok' => $namaKelompok,
                'desa' => $nasabah->desa,
                'ketua' => $nasabah->nama_ketua,
                'jumlah_anggota' => 0,
            ]);
        }

        // Hubungkan nasabah dengan kelompok
        $nasabah->update([
            'kelompok_id' => $kelompok->id,
        ]);
    }

    // Hitung ulang jumlah anggota setiap kelompok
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

public function importJumlahPengajuan(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv|max:5120',
    ]);

    $import = new JumlahPengajuanImport();

    Excel::import(
        $import,
        $request->file('file')
    );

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