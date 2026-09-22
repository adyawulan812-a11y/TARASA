@extends('layouts.app')

@section('title', 'Detail Nasabah')

@section('content')

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Detail Nasabah</h3>
                <p class="text-subtitle text-muted">
                    Informasi lengkap data nasabah TARASA
                </p>
            </div>

            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.nasabah.index') }}">Data Nasabah</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Detail
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">

        {{-- DATA NASABAH --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <i class="bi bi-person-vcard me-2"></i>
                    Data Nasabah
                </h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">No. Nasabah</th>
                                <td>: {{ $nasabah->no_nasabah }}</td>
                            </tr>

                            <tr>
                                <th>NIK</th>
                                <td>: {{ $nasabah->nik }}</td>
                            </tr>

                            <tr>
                                <th>Nama</th>
                                <td>: {{ $nasabah->nama }}</td>
                            </tr>

                            <tr>
                                <th>Jenis Kelamin</th>
                                <td>
                                    :
                                    {{ $nasabah->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </td>
                            </tr>

                            {{-- <tr>
                                <th>Tempat Lahir</th>
                                <td>: {{ $nasabah->tempat_lahir ?? '-' }}</td>
                            </tr> --}}

                            {{-- <tr>
                                <th>Tanggal Lahir</th>
                                <td>
                                    :
                                    {{ $nasabah->tanggal_lahir ? $nasabah->tanggal_lahir->format('d-m-Y') : '-' }}
                                </td>
                            </tr> --}}
                        </table>
                    </div>

                    <div class="col-md-6">
                        <table class="table table-borderless">

                            <tr>
                                <th width="40%">Alamat</th>
                                <td>: {{ $nasabah->alamat ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Desa</th>
                                <td>: {{ $nasabah->desa ?? '-' }}</td>
                            </tr>

                          <tr>
                            <th>Kelompok</th>
                            <td>
                                :
                                @if($nasabah->kelompok)
                                    <span class="badge bg-primary">
                                        {{ $nasabah->kelompok->nama_kelompok }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>

                            {{-- <tr>
                                <th>No. HP</th>
                                <td>: {{ $nasabah->no_hp ?? '-' }}</td>
                            </tr> --}}

                            <tr>
                                <th>Pekerjaan</th>
                                <td>: {{ $nasabah->pekerjaan ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($nasabah->status == 'Aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th>Keterangan</th>
                                <td>: {{ $nasabah->keterangan ?? '-' }}</td>
                            </tr>

                        </table>
                    </div>

                </div>

                <div class="mt-3">

                    <a href="{{ route('admin.nasabah.index') }}"
                       class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.nasabah.edit', $nasabah->id) }}"
                           class="btn btn-warning">
                            <i class="bi bi-pencil me-1"></i>
                            Edit
                        </a>
                    @endif

                </div>

            </div>
        </div>


        {{-- RIWAYAT PENGAJUAN --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Riwayat Pengajuan
                </h4>
            </div>

            <div class="card-body">

                @if($nasabah->pengajuan->count() > 0)

                    <div class="table-responsive">

                        <table class="table table-striped">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No. Pengajuan</th>
                                    <th>Tanggal</th>
                                    <th>Jumlah</th>
                                    <th>Tujuan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($nasabah->pengajuan as $index => $pengajuan)

                                    <tr>

                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            {{ $pengajuan->nomor_pengajuan }}
                                        </td>

                                        <td>
                                            {{ $pengajuan->tanggal_pengajuan->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            Rp {{ number_format($pengajuan->jumlah_pengajuan, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            {{ $pengajuan->tujuan ?? '-' }}
                                        </td>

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

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Belum ada riwayat pengajuan untuk nasabah ini.
                    </div>

                @endif

            </div>
        </div>

    </section>
</div>

@endsection