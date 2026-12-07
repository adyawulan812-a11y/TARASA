@extends('layouts.app')

@section('title', 'Edit Nasabah')

@section('content')

<div class="page-heading">

    {{-- HEADER --}}
    <div class="page-title">
        <div class="row">

            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Data Nasabah</h3>

                <p class="text-subtitle text-muted">
                    Perbarui informasi data nasabah TARASA
                </p>
            </div>

            <div class="col-12 col-md-6 order-md-2 order-first">

                <nav aria-label="breadcrumb"
                     class="breadcrumb-header float-start float-lg-end">

                    <ol class="breadcrumb">

                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.nasabah.index') }}">
                                Data Nasabah
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            Edit
                        </li>

                    </ol>

                </nav>

            </div>

        </div>
    </div>


    {{-- FORM --}}
    <section class="section">

        <div class="card">

            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="bi bi-pencil-square me-2"></i>
                    Form Edit Nasabah
                </h4>
            </div>


            <div class="card-body">

                {{-- ERROR VALIDASI --}}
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


                <form action="{{ route('admin.nasabah.update', $nasabah->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')


                    <div class="row">

                        {{-- NO NASABAH --}}
                        <div class="col-md-6 mb-3">

                            <label for="no_nasabah" class="form-label">
                                No. Nasabah
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="no_nasabah"
                                name="no_nasabah"
                                class="form-control @error('no_nasabah') is-invalid @enderror"
                                value="{{ old('no_nasabah', $nasabah->no_nasabah) }}"
                                required
                            >

                            @error('no_nasabah')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- NIK --}}
                        <div class="col-md-6 mb-3">

                            <label for="nik" class="form-label">
                                NIK
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="nik"
                                name="nik"
                                maxlength="16"
                                class="form-control @error('nik') is-invalid @enderror"
                                value="{{ old('nik', $nasabah->nik) }}"
                                required
                            >

                            @error('nik')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- NAMA --}}
                        <div class="col-md-6 mb-3">

                            <label for="nama" class="form-label">
                                Nama Nasabah
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $nasabah->nama) }}"
                                required
                            >

                            @error('nama')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- JENIS KELAMIN --}}
                        <!-- <div class="col-md-6 mb-3">

                            <label for="jenis_kelamin" class="form-label">
                                Jenis Kelamin
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                id="jenis_kelamin"
                                name="jenis_kelamin"
                                class="form-select @error('jenis_kelamin') is-invalid @enderror"
                                required
                            >

                                <option value="">
                                    -- Pilih Jenis Kelamin --
                                </option>

                                <option value="L"
                                    {{ old('jenis_kelamin', $nasabah->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="P"
                                    {{ old('jenis_kelamin', $nasabah->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                                    Perempuan
                                </option>

                            </select>

                            @error('jenis_kelamin')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div> -->


                        {{-- TEMPAT LAHIR --}}
                        <!-- <div class="col-md-6 mb-3">

                            <label for="tempat_lahir" class="form-label">
                                Tempat Lahir
                            </label>

                            <input
                                type="text"
                                id="tempat_lahir"
                                name="tempat_lahir"
                                class="form-control @error('tempat_lahir') is-invalid @enderror"
                                value="{{ old('tempat_lahir', $nasabah->tempat_lahir) }}"
                                placeholder="Masukkan tempat lahir"
                            >

                            @error('tempat_lahir')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div> -->


                        {{-- TANGGAL PENCAIRAN --}}
                        <div class="col-md-6 mb-3">

                            <label for="tanggal_pencairan" class="form-label">
                                Tanggal Pencairan
                            </label>

                            <input
                                type="date"
                                id="tanggal_pencairan"
                                name="tanggal_pencairan"
                                class="form-control @error('tanggal_pencairan') is-invalid @enderror"
                                value="{{ old('tanggal_pencairan', $nasabah->tanggal_pencairan) }}"
                            >

                            @error('tanggal_pencairan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- JUMLAH PENGAJUAN --}}
                        <div class="col-md-6 mb-3">

                            <label for="jumlah_pengajuan" class="form-label">
                                Jumlah Pengajuan
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                id="jumlah_pengajuan"
                                name="jumlah_pengajuan"
                                class="form-control @error('jumlah_pengajuan') is-invalid @enderror"
                                value="{{ old('jumlah_pengajuan', $nasabah->jumlah_pengajuan) }}"
                                placeholder="Masukkan jumlah pengajuan"
                                required
                            >

                            @error('jumlah_pengajuan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- NAMA KETUA --}}
                    


                        {{-- AHLI WARIS --}}
                        <div class="col-md-6 mb-3">

                            <label for="ahli_waris" class="form-label">
                                Ahli Waris
                            </label>

                            <input
                                type="text"
                                id="ahli_waris"
                                name="ahli_waris"
                                class="form-control @error('ahli_waris') is-invalid @enderror"
                                value="{{ old('ahli_waris', $nasabah->ahli_waris) }}"
                                placeholder="Masukkan nama ahli waris"
                            >

                            @error('ahli_waris')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ALAMAT --}}
                        <div class="col-md-12 mb-3">

                            <label for="alamat" class="form-label">
                                Alamat
                            </label>

                            <textarea
                                id="alamat"
                                name="alamat"
                                rows="3"
                                class="form-control @error('alamat') is-invalid @enderror"
                                placeholder="Masukkan alamat lengkap"
                            >{{ old('alamat', $nasabah->alamat) }}</textarea>

                            @error('alamat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- DESA --}}
                        <div class="col-md-6 mb-3">

                            <label for="desa" class="form-label">
                                Desa
                            </label>

                            <input
                                type="text"
                                id="desa"
                                name="desa"
                                class="form-control @error('desa') is-invalid @enderror"
                                value="{{ old('desa', $nasabah->desa) }}"
                                placeholder="Masukkan desa"
                            >

                            @error('desa')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- PEKERJAAN --}}
                        <div class="col-md-6 mb-3">

                            <label for="pekerjaan" class="form-label">
                                Pekerjaan
                            </label>

                            <input
                                type="text"
                                id="pekerjaan"
                                name="pekerjaan"
                                class="form-control @error('pekerjaan') is-invalid @enderror"
                                value="{{ old('pekerjaan', $nasabah->pekerjaan) }}"
                                placeholder="Masukkan pekerjaan"
                            >

                            @error('pekerjaan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- KELOMPOK --}}
                        <div class="col-md-6 mb-3">

                            <label for="kelompok_id" class="form-label">
                                Kelompok
                            </label>

                            <select
                                id="kelompok_id"
                                name="kelompok_id"
                                class="form-select @error('kelompok_id') is-invalid @enderror"
                            >

                                <option value="">
                                    -- Pilih Kelompok --
                                </option>

                                @foreach($kelompok as $item)

                                    <option
                                        value="{{ $item->id }}"
                                        {{ old('kelompok_id', $nasabah->kelompok_id) == $item->id ? 'selected' : '' }}
                                    >
                                        {{ $item->nama_kelompok }}
                                        @if($item->desa)
                                            - {{ $item->desa }}
                                        @endif
                                    </option>

                                @endforeach

                            </select>

                            @error('kelompok_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- STATUS --}}
                        <!-- <div class="col-md-6 mb-3">

                            <label for="status" class="form-label">
                                Status
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                id="status"
                                name="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required
                            >

                                <option value="Aktif"
                                    {{ old('status', $nasabah->status) == 'Aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="Tidak Aktif"
                                    {{ old('status', $nasabah->status) == 'Tidak Aktif' ? 'selected' : '' }}>
                                    Tidak Aktif
                                </option>

                            </select>

                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div> -->


                        {{-- KETERANGAN --}}
                        <div class="col-md-12 mb-3">

                            <label for="keterangan" class="form-label">
                                Keterangan
                            </label>

                            <textarea
                                id="keterangan"
                                name="keterangan"
                                rows="3"
                                class="form-control @error('keterangan') is-invalid @enderror"
                                placeholder="Tambahkan keterangan jika diperlukan"
                            >{{ old('keterangan', $nasabah->keterangan) }}</textarea>

                            @error('keterangan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <a
                            href="{{ route('admin.nasabah.index') }}"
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