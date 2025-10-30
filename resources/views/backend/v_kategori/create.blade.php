@extends('backend.layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Tambah Kategori Destinasi</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_kategori_destinasi" class="form-label">Nama Kategori Destinasi</label>
                <input type="text" class="form-control" id="nama_kategori_destinasi" name="nama_kategori_destinasi" placeholder="Masukkan nama kategori">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
