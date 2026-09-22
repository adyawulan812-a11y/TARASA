@extends('layouts.app')

@section('title', 'Tambah Pencairan')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-6">
                <h3>Tambah Pencairan</h3>

                <p class="text-subtitle text-muted">
                    Tambahkan data pencairan dana nasabah
                </p>
            </div>

        </div>

    </div>


    <section class="section">

        <div class="card">

            <div class="card-header">

                <h4 class="card-title">

                    <i class="bi bi-cash-stack me-2"></i>

                    Form Pencairan

                </h4>

            </div>


            <div class="card-body">

                @if($errors->any())

                    <div class="alert alert-danger">

                        <strong>
                            Data belum dapat disimpan.
                        </strong>

                        <ul class="mb-0 mt-2">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <form action="{{ route('admin.pencairan.store') }}"
                      method="POST">

                    @csrf


                    <div class="row">


                        {{-- PENGAJUAN --}}
                        <div class="col-md-12 mb-3">

                            <label for="pengajuan_id"
                                   class="form-label">

                                Pengajuan Disetujui
                                <span class="text-danger">*</span>

                            </label>


                            <select name="pengajuan_id"
                                    id="pengajuan_id"
                                    class="form-select @error('pengajuan_id') is-invalid @enderror"
                                    required>

                                <option value="">
                                    -- Pilih Pengajuan --
                                </option>


                                @foreach($pengajuan as $item)

                                    <option value="{{ $item->id }}"
                                        {{ old('pengajuan_id') == $item->id ? 'selected' : '' }}>

                                        {{ $item->nomor_pengajuan }}
                                        -
                                        {{ $item->nasabah->nama }}
                                        -
                                        Rp {{ number_format($item->jumlah_pengajuan, 0, ',', '.') }}

                                    </option>

                                @endforeach

                            </select>


                            <small class="text-muted">
                                Hanya pengajuan dengan status Disetujui yang dapat dicairkan.
                            </small>


                            @error('pengajuan_id')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- NOMOR PENCAIRAN --}}
                        <div class="col-md-6 mb-3">

                            <label for="nomor_pencairan"
                                   class="form-label">

                                Nomor Pencairan
                                <span class="text-danger">*</span>

                            </label>


                            <input type="text"
                                   name="nomor_pencairan"
                                   id="nomor_pencairan"
                                   class="form-control @error('nomor_pencairan') is-invalid @enderror"
                                   value="{{ old('nomor_pencairan') }}"
                                   placeholder="Contoh: PCR-2026-001"
                                   required>


                            @error('nomor_pencairan')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- TANGGAL --}}
                        <div class="col-md-6 mb-3">

                            <label for="tanggal_pencairan"
                                   class="form-label">

                                Tanggal Pencairan
                                <span class="text-danger">*</span>

                            </label>


                            <input type="date"
                                   name="tanggal_pencairan"
                                   id="tanggal_pencairan"
                                   class="form-control @error('tanggal_pencairan') is-invalid @enderror"
                                   value="{{ old('tanggal_pencairan', date('Y-m-d')) }}"
                                   required>


                            @error('tanggal_pencairan')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- JUMLAH --}}
                        <div class="col-md-6 mb-3">

                            <label for="jumlah_pencairan"
                                   class="form-label">

                                Jumlah Pencairan
                                <span class="text-danger">*</span>

                            </label>


                            <div class="input-group">

                                <span class="input-group-text">
                                    Rp
                                </span>

                                <input type="number"
                                       name="jumlah_pencairan"
                                       id="jumlah_pencairan"
                                       class="form-control @error('jumlah_pencairan') is-invalid @enderror"
                                       value="{{ old('jumlah_pencairan') }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="0"
                                       required>

                            </div>


                            @error('jumlah_pencairan')

                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- METODE --}}
                        <div class="col-md-6 mb-3">

                            <label for="metode"
                                   class="form-label">

                                Metode Pencairan

                            </label>


                            <select name="metode"
                                    id="metode"
                                    class="form-select">

                                <option value="">
                                    -- Pilih Metode --
                                </option>

                                <option value="Tunai"
                                    {{ old('metode') == 'Tunai' ? 'selected' : '' }}>
                                    Tunai
                                </option>

                                <option value="Transfer"
                                    {{ old('metode') == 'Transfer' ? 'selected' : '' }}>
                                    Transfer
                                </option>

                            </select>

                        </div>


                        {{-- KETERANGAN --}}
                        <div class="col-md-12 mb-3">

                            <label for="keterangan"
                                   class="form-label">

                                Keterangan

                            </label>


                            <textarea name="keterangan"
                                      id="keterangan"
                                      rows="3"
                                      class="form-control"
                                      placeholder="Tambahkan keterangan jika diperlukan">{{ old('keterangan') }}</textarea>

                        </div>

                    </div>


                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <a href="{{ route('admin.pencairan.index') }}"
                           class="btn btn-secondary">

                            <i class="bi bi-arrow-left me-1"></i>

                            Batal

                        </a>


                        <button type="submit"
                                class="btn btn-primary">

                            <i class="bi bi-save me-1"></i>

                            Simpan Pencairan

                        </button>

                    </div>


                </form>

            </div>

        </div>

    </section>

</div>

@endsection