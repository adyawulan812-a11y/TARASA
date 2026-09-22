@extends('layouts.app')

@section('title', 'Tambah Nasabah')

@section('content')

<div class="page-heading">

    <h3>Tambah Nasabah</h3>

</div>

<div class="page-content">

    <div class="card">

        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.nasabah.store') }}">

                @csrf

                <div class="row">

                    {{-- NO NASABAH --}}
                    <div class="col-md-6 mb-3">

                        <label>No. Nasabah</label>

                        <input type="text"
                               name="no_nasabah"
                               class="form-control"
                               value="{{ old('no_nasabah') }}"
                               required>

                        @error('no_nasabah')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- NIK --}}
                    <div class="col-md-6 mb-3">

                        <label>NIK</label>

                        <input type="text"
                               name="nik"
                               class="form-control"
                               value="{{ old('nik') }}"
                               required>

                        @error('nik')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- NAMA NASABAH --}}
                    <div class="col-md-6 mb-3">

                        <label>Nama Nasabah</label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="{{ old('nama') }}"
                               required>

                        @error('nama')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- NAMA KETUA --}}
                    {{-- <div class="col-md-6 mb-3">

                        <label>Nama Ketua</label>

                        <input type="text"
                               name="nama_ketua"
                               class="form-control"
                               value="{{ old('nama_ketua') }}">

                        @error('nama_ketua')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div> --}}

                    {{-- KELOMPOK --}}
                    <div class="col-md-6 mb-3">

                        <label>Kelompok</label>

                        <select name="kelompok_id" class="form-select">
                            <option value="">-- Pilih Kelompok --</option>

                            @foreach ($kelompok as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('kelompok_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_kelompok }}
                                </option>
                            @endforeach
                        </select>

                        @error('kelompok_id')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    {{-- JENIS KELAMIN --}}
                    {{-- <div class="col-md-6 mb-3">

                        <label>Jenis Kelamin</label>

                        <select name="jenis_kelamin"
                                class="form-select"
                                required>

                            <option value="">
                                Pilih
                            </option>

                            <option value="L"
                                {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                                Laki-laki
                            </option>

                            <option value="P"
                                {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                                Perempuan
                            </option>

                        </select>

                        @error('jenis_kelamin')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div> --}}


                    {{-- TEMPAT LAHIR --}}
                    {{-- <div class="col-md-6 mb-3">

                        <label>Tempat Lahir</label>

                        <input type="text"
                               name="tempat_lahir"
                               class="form-control"
                               value="{{ old('tempat_lahir') }}">

                    </div> --}}


                    {{-- TANGGAL LAHIR --}}
                    {{-- <div class="col-md-6 mb-3">

                        <label>Tanggal Lahir</label>

                        <input type="date"
                               name="tanggal_lahir"
                               class="form-control"
                               value="{{ old('tanggal_lahir') }}">

                    </div> --}}
{{-- JUMLAH PENGAJUAN --}}
<div class="col-md-6 mb-3">

    <label class="form-label">
        Jumlah Pengajuan
    </label>

    <input
        type="number"
        name="jumlah_pengajuan"
        class="form-control"
        value="{{ old('jumlah_pengajuan') }}"
        placeholder="Contoh: 3000000"
    >

    @error('jumlah_pengajuan')
        <small class="text-danger">
            {{ $message }}
        </small>
    @enderror

</div>


{{-- TANGGAL PENCAIRAN --}}
<div class="col-md-6 mb-3">

    <label class="form-label">
        Tanggal Pencairan
    </label>

    <input
        type="date"
        name="tanggal_pencairan"
        class="form-control"
        value="{{ old('tanggal_pencairan') }}"
    >

    @error('tanggal_pencairan')
        <small class="text-danger">
            {{ $message }}
        </small>
    @enderror

</div>

                    {{-- AHLI WARIS --}}
                    <div class="col-md-6 mb-3">

                        <label>Ahli Waris</label>

                        <input type="text"
                               name="ahli_waris"
                               class="form-control"
                               value="{{ old('ahli_waris') }}">

                        @error('ahli_waris')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- PEKERJAAN --}}
                    <div class="col-md-6 mb-3">

                        <label>Pekerjaan</label>

                        <input type="text"
                               name="pekerjaan"
                               class="form-control"
                               value="{{ old('pekerjaan') }}">

                    </div>


                    {{-- DESA --}}
                    <div class="col-md-6 mb-3">

                        <label>Desa</label>

                        <input type="text"
                               name="desa"
                               class="form-control"
                               value="{{ old('desa') }}">

                    </div>


                    {{-- STATUS --}}
                    <div class="col-md-6 mb-3">

                        <label>Status</label>

                        <select name="status"
                                class="form-select">

                            <option value="Aktif"
                                {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="Tidak Aktif"
                                {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>

                        </select>

                    </div>


                    {{-- ALAMAT --}}
                    <div class="col-12 mb-3">

                        <label>Alamat</label>

                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3">{{ old('alamat') }}</textarea>

                    </div>


                    {{-- KETERANGAN --}}
                    {{-- <div class="col-12 mb-3">

                        <label>Keterangan</label>

                        <textarea name="keterangan"
                                  class="form-control"
                                  rows="3">{{ old('keterangan') }}</textarea>

                    </div> --}}

                </div>


                {{-- BUTTON --}}
                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-save"></i>
                    Simpan

                </button>

                <a href="{{ route('admin.nasabah.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection