@extends('layouts.app')

@section('title', 'Edit Pengajuan')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-6">
                <h3>Edit Pengajuan</h3>
                <p class="text-subtitle text-muted">
                    Perbarui data pengajuan nasabah
                </p>
            </div>

        </div>

    </div>


    <section class="section">

        <div class="card">

            <div class="card-header">
                <h4 class="card-title">
                    <i class="bi bi-pencil-square me-2"></i>
                    Form Edit Pengajuan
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


                <form action="{{ route('admin.pengajuan.update', $pengajuan->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')


                    <div class="row">


                        {{-- NASABAH --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Nasabah
                            </label>

                            <select name="nasabah_id"
                                    class="form-select"
                                    required>

                                @foreach($nasabah as $item)

                                    <option value="{{ $item->id }}"
                                        {{ old('nasabah_id', $pengajuan->nasabah_id) == $item->id ? 'selected' : '' }}>

                                        {{ $item->no_nasabah }}
                                        - {{ $item->nama }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- NOMOR --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Nomor Pengajuan
                            </label>

                            <input type="text"
                                   name="nomor_pengajuan"
                                   class="form-control"
                                   value="{{ old('nomor_pengajuan', $pengajuan->nomor_pengajuan) }}"
                                   required>

                        </div>


                        {{-- TANGGAL --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tanggal Pengajuan
                            </label>

                            <input type="date"
                                   name="tanggal_pengajuan"
                                   class="form-control"
                                   value="{{ old('tanggal_pengajuan', $pengajuan->tanggal_pengajuan->format('Y-m-d')) }}"
                                   required>

                        </div>


                        {{-- JUMLAH --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Jumlah Pengajuan
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    Rp
                                </span>

                                <input type="number"
                                       name="jumlah_pengajuan"
                                       class="form-control"
                                       value="{{ old('jumlah_pengajuan', $pengajuan->jumlah_pengajuan) }}"
                                       min="0"
                                       step="0.01"
                                       required>

                            </div>

                        </div>


                        {{-- TUJUAN --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Tujuan Pengajuan
                            </label>

                            <textarea name="tujuan"
                                      rows="3"
                                      class="form-control">{{ old('tujuan', $pengajuan->tujuan) }}</textarea>

                        </div>


                        {{-- STATUS --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select name="status"
                                    class="form-select">

                                @foreach(['Diajukan', 'Diproses', 'Disetujui', 'Ditolak', 'Dicairkan'] as $status)

                                    <option value="{{ $status }}"
                                        {{ old('status', $pengajuan->status) == $status ? 'selected' : '' }}>

                                        {{ $status }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- KETERANGAN --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Keterangan
                            </label>

                            <textarea name="keterangan"
                                      rows="3"
                                      class="form-control">{{ old('keterangan', $pengajuan->keterangan) }}</textarea>

                        </div>

                    </div>


                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <a href="{{ route('admin.pengajuan.index') }}"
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
