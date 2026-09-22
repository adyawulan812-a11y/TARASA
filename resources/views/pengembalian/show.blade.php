@extends('layouts.app')

@section('title', 'Detail Pengembalian')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-6">

                <h3>Detail Pengembalian</h3>

                <p class="text-subtitle text-muted">
                    Informasi lengkap pembayaran pengembalian.
                </p>

            </div>

        </div>

    </div>


    <section class="section">

        <div class="card">

            <div class="card-header">

                <h4 class="card-title">
                    Informasi Pembayaran
                </h4>

            </div>


            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <table class="table table-borderless">

                            <tr>
                                <th width="40%">
                                    Nomor Pembayaran
                                </th>

                                <td>
                                    {{ $pengembalian->nomor_pembayaran }}
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    Tanggal Pembayaran
                                </th>

                                <td>
                                    {{ $pengembalian->tanggal_pembayaran?->format('d F Y') ?? '-' }}
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    Jumlah Bayar
                                </th>

                                <td>
                                    <strong class="text-primary">
                                        Rp
                                        {{ number_format($pengembalian->jumlah_bayar, 0, ',', '.') }}
                                    </strong>
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    Keterangan
                                </th>

                                <td>
                                    {{ $pengembalian->keterangan ?? '-' }}
                                </td>
                            </tr>

                        </table>

                    </div>


                    <div class="col-md-6">

                        <h5 class="mb-3">
                            Data Nasabah
                        </h5>


                        <table class="table table-borderless">

                            <tr>
                                <th width="40%">
                                    Nama
                                </th>

                                <td>
                                    {{ $pengembalian->pencairan?->pengajuan?->nasabah?->nama ?? '-' }}
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    NIK
                                </th>

                                <td>
                                    {{ $pengembalian->pencairan?->pengajuan?->nasabah?->nik ?? '-' }}
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    No. Nasabah
                                </th>

                                <td>
                                    {{ $pengembalian->pencairan?->pengajuan?->nasabah?->no_nasabah ?? '-' }}
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    No. Pengajuan
                                </th>

                                <td>
                                    {{ $pengembalian->pencairan?->pengajuan?->nomor_pengajuan ?? '-' }}
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    No. Pencairan
                                </th>

                                <td>
                                    {{ $pengembalian->pencairan?->nomor_pencairan ?? '-' }}
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    Jumlah Pencairan
                                </th>

                                <td>
                                    Rp
                                    {{ number_format($pengembalian->pencairan?->jumlah_pencairan ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>

                        </table>

                    </div>

                </div>


                <hr>


                <div class="d-flex gap-2">

                    <a href="{{ route('admin.pengembalian.index') }}"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>
                        Kembali

                    </a>


                    @if(auth()->user()->role === 'admin')

                        <a href="{{ route('admin.pengembalian.edit', $pengembalian->id) }}"
                           class="btn btn-warning">

                            <i class="bi bi-pencil"></i>
                            Edit

                        </a>

                    @endif

                </div>

            </div>

        </div>

    </section>

</div>

@endsection