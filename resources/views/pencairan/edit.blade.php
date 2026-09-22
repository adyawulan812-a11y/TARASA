```blade
@extends('layouts.app')

@section('title', 'Edit Pencairan')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-6">
                <h3>Edit Pencairan</h3>

                <p class="text-subtitle text-muted">
                    Perbarui data pencairan dana
                </p>
            </div>

        </div>

    </div>


    <section class="section">

        <div class="card">

            <div class="card-header">

                <h4 class="card-title">

                    <i class="bi bi-pencil-square me-2"></i>

                    Form Edit Pencairan

                </h4>

            </div>


            <div class="card-body">

                @if($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <form action="{{ route('admin.pencairan.update', $pencairan->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')


                    <div class="row">


                        {{-- PENGAJUAN --}}
                        <div class="col-md-12 mb-3">

                            <label for="pengajuan_id"
                                   class="form-label">

                                Pengajuan
                                <span class="text-danger">*</span>

                            </label>


                            <select name="pengajuan_id"
                                    id="pengajuan_id"
                                    class="form-select"
                                    required>

                                @foreach($pengajuan as $item)

                                    <option value="{{ $item->id }}"
                                        {{ old('pengajuan_id', $pencairan->pengajuan_id) == $item->id ? 'selected' : '' }}>

                                        {{ $item->nomor_pengajuan }}
                                        -
                                        {{ $item->nasabah->nama }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- NOMOR --}}
                        <div class="col-md-6 mb-3">

                            <label for="nomor_pencairan"
                                   class="form-label">

                                Nomor Pencairan
                                <span class="text-danger">*</span>

                            </label>


                            <input type="text"
                                   name="nomor_pencairan"
                                   id="nomor_pencairan"
                                   class="form-control"
                                   value="{{ old('nomor_pencairan', $pencairan->nomor_pencairan) }}"
                                   required>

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
                                   class="form-control"
                                   value="{{ old('tanggal_pencairan', $pencairan->tanggal_pencairan->format('Y-m-d')) }}"
                                   required>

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
                                       class="form-control"
                                       value="{{ old('jumlah_pencairan', $pencairan->jumlah_pencairan) }}"
                                       min="0"
                                       step="0.01"
                                       required>

                            </div>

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
                                    {{ old('metode', $pencairan->metode) == 'Tunai' ? 'selected' : '' }}>

                                    Tunai

                                </option>

                                <option value="Transfer"
                                    {{ old('metode', $pencairan->metode) == 'Transfer' ? 'selected' : '' }}>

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
                                      class="form-control">{{ old('keterangan', $pencairan->keterangan) }}</textarea>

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

                            Simpan Perubahan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>

</div>

@endsection
```
