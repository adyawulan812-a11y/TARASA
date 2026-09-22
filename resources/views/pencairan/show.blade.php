@extends('layouts.app')

@section('title', 'Detail Pencairan')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-6">
                <h3>Detail Pencairan</h3>

                <p class="text-subtitle text-muted">
                    Informasi lengkap pencairan dana nasabah
                </p>
            </div>

        </div>

    </div>


    <section class="section">

        <div class="card">

            <div class="card-header">

                <h4 class="card-title">

                    <i class="bi bi-cash-stack me-2"></i>

                    Informasi Pencairan

                </h4>

            </div>


            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <table class="table table-borderless">

                            <tr>

                                <th width="45%">
                                    No. Pencairan
                                </th>

                                <td>
                                    : {{ $pencairan->nomor_pencairan }}
                                </td>

                            </tr>


                            <tr>

                                <th>
                                    No. Pengajuan
                                </th>

                                <td>
                                    : {{ $pencairan->pengajuan->nomor_pengajuan }}
                                </td>

                            </tr>


                            <tr>

                                <th>
                                    Nasabah
                                </th>

                                <td>
                                    : {{ $pencairan->pengajuan->nasabah->nama }}
                                </td>

                            </tr>


                            <tr>

                                <th>
                                    No. Nasabah
                                </th>

                                <td>
                                    : {{ $pencairan->pengajuan->nasabah->no_nasabah }}
                                </td>

                            </tr>

                        </table>

                    </div>


                    <div class="col-md-6">

                        <table class="table table-borderless">

                            <tr>

                                <th width="45%">
                                    Tanggal Pencairan
                                </th>

                                <td>
                                    : {{ $pencairan->tanggal_pencairan->format('d-m-Y') }}
                                </td>

                            </tr>


                            <tr>

                                <th>
                                    Jumlah Pencairan
                                </th>

                                <td>

                                    :
                                    <strong>
                                        Rp {{ number_format($pencairan->jumlah_pencairan, 0, ',', '.') }}
                                    </strong>

                                </td>

                            </tr>


                            <tr>

                                <th>
                                    Metode
                                </th>

                                <td>
                                    : {{ $pencairan->metode ?? '-' }}
                                </td>

                            </tr>

                        </table>

                    </div>


                    <div class="col-12">

                        <hr>

                        <h6>
                            Keterangan
                        </h6>

                        <p>
                            {{ $pencairan->keterangan ?? '-' }}
                        </p>

                    </div>

                </div>


                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('admin.pencairan.index') }}"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-left me-1"></i>

                        Kembali

                    </a>


                    @if(Auth::user()->role === 'admin')

                        <a href="{{ route('admin.pencairan.edit', $pencairan->id) }}"
                           class="btn btn-warning">

                            <i class="bi bi-pencil me-1"></i>

                            Edit

                        </a>

                    @endif

                </div>

            </div>

        </div>


       {{-- ANGSURAN --}}
<div class="card mt-4">

    <div class="card-header">
        <h4 class="card-title mb-0">
            <i class="bi bi-calendar-check me-2"></i>
            Angsuran
        </h4>
    </div>

    <div class="card-body">

        <p class="text-muted">
            Kelola jadwal dan pembayaran angsuran dari pencairan ini.
        </p>

        <a href="{{ route('admin.angsuran.index', $pencairan->id) }}"
           class="btn btn-primary">

            <i class="bi bi-calendar-check me-1"></i>
            Kelola Angsuran

        </a>

    </div>

</div>

    </section>

</div>

@endsection
