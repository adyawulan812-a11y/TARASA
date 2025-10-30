@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">Daftar Kategori Destinasi</h4>

    <!-- 🔍 FORM PENCARIAN -->
    <form action="{{ route('kategori.index') }}" method="GET" class="d-flex mb-3" role="search">
        <input class="form-control me-2" type="search" name="search"
               placeholder="Cari kategori destinasi..."
               value="{{ request('search') }}">
        <button class="btn btn-primary" type="submit">
            <i class="fa fa-search me-1"></i> Cari
        </button>
    </form>

    <!-- 🧾 TABEL DATA KATEGORI -->
    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kategori as $key => $k)
                <tr>
                    <td>{{ $key + $kategori->firstItem() }}</td>
                    <td>{{ $k->nama_kategori_destinasi }}</td>
                    <td>{{ $k->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Tidak ada data ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- 🔢 PAGINATION -->
    {{ $kategori->links() }}
</div>
@endsection
