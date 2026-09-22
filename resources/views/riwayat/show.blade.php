@extends('layouts.app')

@section('title', 'Detail Riwayat Nasabah')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-6">

                <h3>Detail Riwayat Nasabah</h3>

                <p class="text-subtitle text-muted">
                    Riwayat transaksi nasabah berdasarkan tahun.
                </p>

            </div>

        </div>

    </div>


    <section class="section">


        {{-- DATA NASABAH --}}

        <div class="card">

            <div class="card-header">

                <h4 class="card-title">
                    Data Nasabah
                </h4>

            </div>


            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <table class="table table-borderless">

                            <tr>
                                <th width="40%">
                                    No. Nasabah
                                </th>

                                <td>
                                    {{ $nasabah->no_nasabah }}
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    Nama
                                </th>

                                <td>
                                    {{ $nasabah->nama }}
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    NIK
                                </th>

                                <td>
                                    {{ $nasabah->nik }}
                                </td>
                            </tr>

                        </table>

                    </div>


                    <div class="col-md-6">

                        <table class="table table-borderless">

                            <tr>
                                <th width="40%">
                                    Jenis Kelamin
                                </th>

                                <td>
                                    {{ $nasabah->jenis_kelamin }}
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    Desa
                                </th>

                                <td>
                                    {{ $nasabah->desa ?? '-' }}
                                </td>
                            </tr>


                            <tr>
                                <th>
                                    Status
                                </th>

                                <td>
                                    {{ $nasabah->status }}
                                </td>
                            </tr>

                        </table>

                    </div>

                </div>

            </div>

        </div>


        {{-- TAHUN --}}

        <div class="card">

            <div class="card-header">

                <h4 class="card-title">

                    Riwayat

                    @if($tahun)
                        Tahun {{ $tahun }}
                    @else
                        Semua Tahun
                    @endif

                </h4>

            </div>


            <div class="card-body">


                @forelse($nasabah->pengajuan as $pengajuan)

                    <div class="card border mb-4">

                        <div class="card-header">

                            <div class="d-flex justify-content-between">

                                <strong>
                                    Pengajuan:
                                    {{ $pengajuan->nomor_pengajuan }}
                                </strong>

                                <span class="badge bg-primary">

                                    {{ $pengajuan->status }}

                                </span>

                            </div>

                        </div>


                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-6">

                                    <p>
                                        <strong>
                                            Tanggal Pengajuan:
                                        </strong>

                                        {{ $pengajuan->tanggal_pengajuan?->format('d/m/Y') ?? '-' }}
                                    </p>


                                    <p>
                                        <strong>
                                            Jumlah Pengajuan:
                                        </strong>

                                        Rp
                                        {{ number_format($pengajuan->jumlah_pengajuan, 0, ',', '.') }}
                                    </p>


                                    <p>
                                        <strong>
                                            Tujuan:
                                        </strong>

                                        {{ $pengajuan->tujuan ?? '-' }}
                                    </p>

                                </div>


                                <div class="col-md-6">

                                    @if($pengajuan->pencairan)

                                        <p>
                                            <strong>
                                                No. Pencairan:
                                            </strong>

                                            {{ $pengajuan->pencairan->nomor_pencairan }}
                                        </p>


                                        <p>
                                            <strong>
                                                Tanggal Pencairan:
                                            </strong>

                                            {{ $pengajuan->pencairan->tanggal_pencairan?->format('d/m/Y') ?? '-' }}
                                        </p>


                                        <p>
                                            <strong>
                                                Jumlah Pencairan:
                                            </strong>

                                            Rp
                                            {{ number_format($pengajuan->pencairan->jumlah_pencairan, 0, ',', '.') }}
                                        </p>

                                    @else

                                        <p class="text-muted">
                                            Belum ada pencairan.
                                        </p>

                                    @endif

                                </div>

                            </div>


                            {{-- PENGEMBALIAN --}}

                            @if($pengajuan->pencairan)

                                <hr>

                                <h6 class="mb-3">
                                    Riwayat Pengembalian
                                </h6>


                                @if($pengajuan->pencairan->pengembalian->count() > 0)

                                    <div class="table-responsive">

                                        <table class="table table-sm table-bordered">

                                            <thead>

                                                <tr>

                                                    <th>No</th>

                                                    <th>No. Pembayaran</th>

                                                    <th>Tanggal</th>

                                                    <th>Jumlah Bayar</th>

                                                    <th>Keterangan</th>

                                                </tr>

                                            </thead>


                                            <tbody>

                                                @foreach($pengajuan->pencairan->pengembalian as $pembayaran)

                                                    <tr>

                                                        <td>
                                                            {{ $loop->iteration }}
                                                        </td>

                                                        <td>
                                                            {{ $pembayaran->nomor_pembayaran }}
                                                        </td>

                                                        <td>
                                                            {{ $pembayaran->tanggal_pembayaran?->format('d/m/Y') ?? '-' }}
                                                        </td>

                                                        <td>

                                                            Rp
                                                            {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}

                                                        </td>

                                                        <td>
                                                            {{ $pembayaran->keterangan ?? '-' }}
                                                        </td>

                                                    </tr>

                                                @endforeach

                                            </tbody>


                                            <tfoot>

                                                <tr>

                                                    <th colspan="3"
                                                        class="text-end">

                                                        Total Pengembalian

                                                    </th>

                                                    <th>

                                                        Rp
                                                        {{ number_format(
                                                            $pengajuan->pencairan->pengembalian->sum('jumlah_bayar'),
                                                            0,
                                                            ',',
                                                            '.'
                                                        ) }}

                                                    </th>

                                                    <th></th>

                                                </tr>

                                            </tfoot>

                                        </table>

                                    </div>

                                @else

                                    <p class="text-muted">
                                        Belum ada pembayaran.
                                    </p>

                                @endif

                            @endif

                        </div>

                    </div>


                @empty

                    <div class="text-center py-4">

                        <i class="bi bi-inbox fs-1 text-muted"></i>

                        <p class="mt-2">
                            Tidak ada riwayat
                            @if($tahun)
                                pada tahun {{ $tahun }}
                            @endif
                        </p>

                    </div>

                @endforelse


                <a href="{{ route('admin.riwayat.index', [
                    'tahun' => $tahun
                ]) }}"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

            </div>

        </div>

    </section>

</div>

@endsection