@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h3 class="fw-bold mb-4">
        Tambah Kelompok
    </h3>

    <div class="card shadow-sm">

        <div class="card-body">

            <form action="{{ route('admin.kelompok.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Nama Kelompok
                    </label>

                    <input type="text"
                           name="nama_kelompok"
                           class="form-control"
                           placeholder="Contoh: Nawang Sari"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Desa
                    </label>

                    <input type="text"
                           name="desa"
                           class="form-control"
                           placeholder="Contoh: Tarub"
                           required>
                </div>

                {{-- <div class="mb-3">
                    <label class="form-label">
                        Ketua Kelompok
                    </label>

                    <input type="text"
                           name="ketua"
                           class="form-control"
                           placeholder="Nama ketua kelompok">
                </div> --}}

                <button type="submit"
                        class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('admin.kelompok.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

@endsection