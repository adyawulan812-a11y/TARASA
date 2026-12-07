<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use Illuminate\Http\Request;

class KelompokController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $kelompok = Kelompok::withCount('nasabah')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_kelompok', 'like', '%' . $search . '%')
                      ->orWhere('desa', 'like', '%' . $search . '%');
                });
            })
            ->paginate(10)
            ->withQueryString();

        return view('kelompok.index', compact('kelompok', 'search'));
    }

    public function create()
    {
        return view('kelompok.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelompok' => 'required|string|max:100',
            'desa' => 'required|string|max:100',
        ]);

        Kelompok::create([
            'nama_kelompok' => $validated['nama_kelompok'],
            'desa' => $validated['desa'],
            'jumlah_anggota' => 0,
        ]);

        return redirect()
            ->route('admin.kelompok.index')
            ->with('success', 'Kelompok berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kelompok = Kelompok::with('nasabah')->findOrFail($id);

        return view('kelompok.show', compact('kelompok'));
    }

    public function edit($id)
    {
        $kelompok = Kelompok::findOrFail($id);

        return view('kelompok.edit', compact('kelompok'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_kelompok' => 'required|string|max:100',
            'desa' => 'required|string|max:100',
        ]);

        $kelompok = Kelompok::findOrFail($id);

        $kelompok->update([
            'nama_kelompok' => $validated['nama_kelompok'],
            'desa' => $validated['desa'],
        ]);

        return redirect()
            ->route('admin.kelompok.index')
            ->with('success', 'Kelompok berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kelompok = Kelompok::findOrFail($id);

        if ($kelompok->nasabah()->exists()) {
            return redirect()
                ->route('admin.kelompok.index')
                ->with('error', 'Kelompok masih memiliki anggota nasabah dan tidak dapat dihapus.');
        }

        $kelompok->delete();

        return redirect()
            ->route('admin.kelompok.index')
            ->with('success', 'Kelompok berhasil dihapus.');
    }
}
