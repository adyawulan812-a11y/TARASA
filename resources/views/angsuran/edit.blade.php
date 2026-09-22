@extends('layouts.app')

@section('title', 'Edit Angsuran')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-6">

                <h3>Edit Angsuran</h3>

                <p class="text-subtitle text-muted">
                    Perbarui data angsuran nasabah
                </p>

            </div>

        </div>

    </div>


    <section class="section">

        <div class="card">

            <div class="card-header">

                <h4 class="card-title">
                    <i class="bi bi-pencil-square me-2"></i>
                    Form Edit Angsuran
                </h4>

            </div>


            <div class="card-body">

                <form action="{{ route(
                    'admin.angsuran.update',
                    $angsuran->id
                ) }}"
                method="POST">

                    @csrf
                    @method('PUT')


                    <div class="row">


                        {{-- ANGSURAN KE --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Angsuran Ke
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="angsuran_ke"
                                   class="form-control"
                                   value="{{ old(
                                       'angsuran_ke',
                                       $angsuran->angsuran_ke
                                   ) }}"
                                   min="1"
                                   required>

                        </div>


                        {{-- JATUH TEMPO --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tanggal Jatuh Tempo
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="tanggal_jatuh_tempo"
                                   class="form-control"
                                   value="{{ old(
                                       'tanggal_jatuh_tempo',
                                       optional($angsuran->tanggal_jatuh_tempo)->format('Y-m-d')
                                   ) }}"
                                   required>

                        </div>


                        {{-- POKOK --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Pokok
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    Rp
                                </span>

                                <input type="number"
                                       name="pokok"
                                       class="form-control"
                                       value="{{ old(
                                           'pokok',
                                           $angsuran->pokok
                                       ) }}"
                                       min="0"
                                       step="0.01"
                                       required>

                            </div>

                        </div>


                        {{-- JASA --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Jasa
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    Rp
                                </span>

                                <input type="number"
                                       name="jasa"
                                       class="form-control"
                                       value="{{ old(
                                           'jasa',
                                           $angsuran->jasa
                                       ) }}"
                                       min="0"
                                       step="0.01"
                                       required>

                            </div>

                        </div>


                        {{-- JUMLAH ANGSURAN --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Jumlah Angsuran
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    Rp
                                </span>

                                <input type="number"
                                       name="jumlah_angsuran"
                                       class="form-control"
                                       value="{{ old(
                                           'jumlah_angsuran',
                                           $angsuran->jumlah_angsuran
                                       ) }}"
                                       min="0"
                                       step="0.01"
                                       required>

                            </div>

                        </div>


                        {{-- STATUS --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status
                                <span class="text-danger">*</span>
                            </label>

                            <select name="status"
                                    class="form-select"
                                    required>

                                <option value="Belum Bayar"
                                    {{ old(
                                        'status',
                                        $angsuran->status
                                    ) == 'Belum Bayar' ? 'selected' : '' }}>
                                    Belum Bayar
                                </option>

                                <option value="Lunas"
                                    {{ old(
                                        'status',
                                        $angsuran->status
                                    ) == 'Lunas' ? 'selected' : '' }}>
                                    Lunas
                                </option>

                            </select>

                        </div>


                        {{-- TANGGAL BAYAR --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tanggal Bayar
                            </label>

                            <input type="date"
                                   name="tanggal_bayar"
                                   class="form-control"
                                   value="{{ old(
                                       'tanggal_bayar',
                                       optional($angsuran->tanggal_bayar)->format('Y-m-d')
                                   ) }}">

                        </div>

                    </div>


                    <div class="d-flex justify-content-end gap-2 mt-4">

                       <a href="{{ route('admin.angsuran.index', $angsuran->pencairan_id) }}"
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