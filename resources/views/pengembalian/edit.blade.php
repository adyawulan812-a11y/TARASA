@extends('layouts.app')

@section('title', 'Edit Pengembalian')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12">

                <h3>Edit Pengembalian</h3>

                <p class="text-subtitle text-muted">
                    Perbarui data pembayaran pengembalian.
                </p>

            </div>

        </div>

    </div>


    <section class="section">

        <div class="card">

            <div class="card-header">

                <h4 class="card-title">
                    Form Edit Pengembalian
                </h4>

            </div>


            <div class="card-body">

                <form action="{{ route('admin.pengembalian.update', $pengembalian->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')


                    {{-- Pencairan --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Pencairan
                            <span class="text-danger">*</span>
                        </label>

                        <select name="pencairan_id"
                                class="form-select @error('pencairan_id') is-invalid @enderror">

                            @foreach($pencairan as $item)

                                <option value="{{ $item->id }}"
                                    {{ old('pencairan_id', $pengembalian->pencairan_id) == $item->id ? 'selected' : '' }}>

                                    {{ $item->nomor_pencairan }}
                                    -
                                    {{ $item->pengajuan?->nasabah?->nama ?? '-' }}

                                </option>

                            @endforeach

                        </select>

                        @error('pencairan_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Nomor --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Nomor Pembayaran
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="nomor_pembayaran"
                               class="form-control @error('nomor_pembayaran') is-invalid @enderror"
                               value="{{ old('nomor_pembayaran', $pengembalian->nomor_pembayaran) }}">

                        @error('nomor_pembayaran')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Tanggal --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Tanggal Pembayaran
                            <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tanggal_pembayaran"
                               class="form-control @error('tanggal_pembayaran') is-invalid @enderror"
                               value="{{ old('tanggal_pembayaran', $pengembalian->tanggal_pembayaran?->format('Y-m-d')) }}">

                        @error('tanggal_pembayaran')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Jumlah --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Jumlah Bayar
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="jumlah_bayar"
                               class="form-control @error('jumlah_bayar') is-invalid @enderror"
                               value="{{ old('jumlah_bayar', $pengembalian->jumlah_bayar) }}"
                               min="0.01"
                               step="0.01">

                        @error('jumlah_bayar')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Keterangan --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                                  rows="4"
                                  class="form-control">{{ old('keterangan', $pengembalian->keterangan) }}</textarea>

                    </div>


                    <div class="d-flex gap-2">

                        <button type="submit"
                                class="btn btn-primary">

                            <i class="bi bi-save"></i>
                            Update

                        </button>


                        <a href="{{ route('admin.pengembalian.index') }}"
                           class="btn btn-secondary">

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </section>

</div>

@endsection