@extends('layouts.app')

@section('title', 'Detail Pengajuan')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-6">
                <h3>Detail Pengajuan</h3>
                <p class="text-subtitle text-muted">
                    Informasi lengkap pengajuan nasabah
                </p>
            </div>

        </div>

    </div>


    <section class="section">

        <div class="card">

            <div class="card-header">
                <h4 class="card-title">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Informasi Pengajuan
                </h4>
            </div>


            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <table class="table table-borderless">

                            <tr>
                                <th width="40%">No. Pengajuan</th>
                                <td>
                                    : {{ $pengajuan->nomor_pengajuan }}
                                </td>
                            </tr>

                            <tr>
                                <th>Nasabah</th>
                                <td>
                                    : {{ $pengajuan->nasabah->nama }}
                                </td>
                            </tr>

                            <tr>
                                <th>No. Nasabah</th>
                                <td>
                                    : {{ $pengajuan->nasabah->no_nasabah }}
                                </td>
                            </tr>

                            <tr>
                                <th>NIK</th>
                                <td>
                                    : {{ $pengajuan->nasabah->nik }}
                                </td>
                            </tr>

                        </table>

                    </div>


                    <div class="col-md-6">

                        <table class="table table-borderless">

                            <tr>
                                <th width="40%">Tanggal</th>
                                <td>
                                    : {{ $pengajuan->tanggal_pengajuan->format('d-m-Y') }}
                                </td>
                            </tr>

                            <tr>
                                <th>Jumlah</th>
                                <td>
                                    :
                                    <strong>
                                        Rp {{ number_format($pengajuan->jumlah_pengajuan, 0, ',', '.') }}
                                    </strong>
                                </td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>

                                    @if($pengajuan->status == 'Diajukan')

                                        <span class="badge bg-warning">
                                            Diajukan
                                        </span>

                                    @elseif($pengajuan->status == 'Diproses')

                                        <span class="badge bg-info">
                                            Diproses
                                        </span>

                                    @elseif($pengajuan->status == 'Disetujui')

                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>

                                    @elseif($pengajuan->status == 'Ditolak')

                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>

                                    @else

                                        <span class="badge bg-primary">
                                            Dicairkan
                                        </span>

                                    @endif

                                </td>
                            </tr>

                        </table>

                    </div>


                    <div class="col-12">

                        <hr>

                        <h6>Tujuan Pengajuan</h6>

                        <p>
                            {{ $pengajuan->tujuan ?? '-' }}
                        </p>


                        <h6>Keterangan</h6>

                        <p>
                            {{ $pengajuan->keterangan ?? '-' }}
                        </p>

                    </div>

                </div>


                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('admin.pengajuan.index') }}"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali

                    </a>


                    @if(Auth::user()->role === 'admin')

                        <a href="{{ route('admin.pengajuan.edit', $pengajuan->id) }}"
                           class="btn btn-warning">

                            <i class="bi bi-pencil me-1"></i>
                            Edit

                        </a>

                    @endif

                </div>

            </div>

        </div>


        {{-- RIWAYAT PENCAIRAN --}}
        <div class="card">

            <div class="card-header">

                <h4 class="card-title">
                    <i class="bi bi-cash-stack me-2"></i>
                    Data Pencairan
                </h4>

            </div>


            <div class="card-body">

                @if($pengajuan->pencairan)

                    <table class="table table-borderless">

                        <tr>
                            <th width="25%">Nomor Pencairan</th>
                            <td>
                                {{ $pengajuan->pencairan->nomor_pencairan }}
                            </td>
                        </tr>

                        <tr>
                            <th>Tanggal Pencairan</th>
                            <td>
                                {{ $pengajuan->pencairan->tanggal_pencairan->format('d-m-Y') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Jumlah Pencairan</th>
                            <td>
                                Rp {{ number_format($pengajuan->pencairan->jumlah_pencairan, 0, ',', '.') }}
                            </td>
                        </tr>

                    </table>

                @else

                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Pengajuan ini belum memiliki data pencairan.
                    </div>

                @endif

            </div>

        </div>

    </section>

</div>

@endsection