@extends('layouts.app')

@section('title', 'Edit Kelompok')

@section('content')

<div class="page-heading">

    <div class="d-flex justify-content-between align-items-center">

        <div>
            <h3>Edit Data Kelompok</h3>

            <p class="text-muted">
                Perbarui data kelompok BUMDesma Tarub LKD
            </p>
        </div>

    </div>

</div>

<div class="page-content">

    <section class="section">

        <div class="card">

            <div class="card-header">
                <h4 class="card-title">
                    <i class="bi bi-pencil-square me-2"></i>
                    Form Edit Kelompok
                </h4>
            </div>

            <div class="card-body">

                @if ($errors->any())

                    <div class="alert alert-danger">

                        <h6>
                            <i class="bi bi-exclamation-circle me-2"></i>
                            Terdapat kesalahan:
                        </h6>

                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                @endif

                <form
                    action="{{ route('admin.kelompok.update', $kelompok->id) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- NAMA KELOMPOK --}}
                        <div class="col-md-6 mb-3">

                            <label for="nama_kelompok" class="form-label">
                                Nama Kelompok
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="nama_kelompok"
                                name="nama_kelompok"
                                class="form-control @error('nama_kelompok') is-invalid @enderror"
                                value="{{ old('nama_kelompok', $kelompok->nama_kelompok) }}"
                                required
                            >

                            @error('nama_kelompok')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- DESA --}}
                        <div class="col-md-6 mb-3">

                            <label for="desa" class="form-label">
                                Desa
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="desa"
                                name="desa"
                                class="form-control @error('desa') is-invalid @enderror"
                                value="{{ old('desa', $kelompok->desa) }}"
                                required
                            >

                            @error('desa')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- KETUA --}}
                        {{-- <div class="col-md-6 mb-3">

                            <label for="ketua" class="form-label">
                                Ketua Kelompok
                            </label>

                            <input
                                type="text"
                                id="ketua"
                                name="ketua"
                                class="form-control @error('ketua') is-invalid @enderror"
                                value="{{ old('ketua', $kelompok->ketua) }}"
                            >

                            @error('ketua')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div> --}}


                        {{-- JUMLAH ANGGOTA --}}
                        {{-- <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Jumlah Anggota
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $kelompok->nasabah()->count() }} Orang"
                                readonly
                            >

                            <small class="text-muted">
                                Jumlah anggota dihitung otomatis dari data nasabah.
                            </small>

                        </div>

                    </div> --}}


                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <a
                            href="{{ route('admin.kelompok.index') }}"
                            class="btn btn-secondary"
                        >
                            <i class="bi bi-arrow-left me-1"></i>
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>

</div>

@endsection