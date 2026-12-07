@extends('layouts.app')

@section('title', 'Detail Laporan Nasabah')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --nz-primary: #1A5FB8;
        --nz-primary-dk: #124a94;
        --nz-primary-soft: #e3edfa;
        --nz-ink: #1a2c42;
        --nz-text: #34465c;
        --nz-muted: #5f6f82;
        --nz-line: #e2e8f0;
        --nz-mist: #f2f5fa;
        --nz-green-dk: #157a52;
        --nz-green-soft: #e0f4ea;
        --nz-violet: #6d4bb5;
        --nz-violet-soft: #ece6f9;
    }

    .laporan-detail {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--nz-text);
    }

    /* ===== Panel judul ===== */
    .laporan-detail .page-title {
        margin-bottom: 1.5rem;
        padding: 20px 26px;
        background: #eef4fd;
        border: 1px solid #d9e6f8;
        border-radius: 16px;
        box-shadow: inset 6px 0 0 var(--nz-primary);
    }

    .laporan-detail .page-title h3 {
        margin-bottom: 4px;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--nz-ink);
    }

    .laporan-detail .page-title .text-subtitle {
        margin-bottom: 0;
        font-size: 14px;
        color: var(--nz-muted) !important;
    }

    /* ===== Kartu ===== */
    .laporan-detail .card {
        border: 1px solid var(--nz-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(26, 95, 184, 0.06);
        margin-bottom: 1.25rem;
        overflow: hidden;
    }

    .laporan-detail .card-nasabah  { border-top: 4px solid var(--nz-primary); }
    .laporan-detail .card-kelompok { border-top: 4px solid var(--nz-violet); }

    .laporan-detail .card-header {
        background: #fff;
        border-bottom: 1px solid var(--nz-line);
        padding: 20px 26px;
    }

    .laporan-detail .card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: var(--nz-ink);
    }

    .laporan-detail .card-kelompok .card-title::before {
        content: "";
        display: inline-block;
        width: 10px;
        height: 10px;
        margin-right: 10px;
        border-radius: 50%;
        background: var(--nz-violet);
        box-shadow: 0 0 0 4px var(--nz-violet-soft);
    }

    .laporan-detail .card-body {
        padding: 26px;
    }

    /* ===== Tabel detail: label kiri, isi kanan ===== */
    .laporan-detail .table {
        margin-bottom: 0;
    }

    .laporan-detail .table-borderless > tbody > tr > th,
    .laporan-detail .table-borderless > tbody > tr > td {
        padding: 12px 8px;
        font-size: 14px;
        border-bottom: 1px dashed var(--nz-line);
    }

    .laporan-detail .table-borderless > tbody > tr:last-child > th,
    .laporan-detail .table-borderless > tbody > tr:last-child > td {
        border-bottom: 0;
    }

    .laporan-detail .table-borderless > tbody > tr > th {
        color: var(--nz-muted);
        font-weight: 600;
    }

    .laporan-detail .table-borderless > tbody > tr > td {
        color: var(--nz-ink);
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    /* ===== Informasi kelompok: kotak berwarna ===== */
    .laporan-detail .info-tile {
        height: 100%;
        padding: 16px 20px;
        border-radius: 14px;
    }

    .laporan-detail .info-tile strong {
        display: block;
        margin-bottom: 4px;
        font-size: 12.5px;
        font-weight: 600;
    }

    .laporan-detail .info-tile p {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: var(--nz-ink);
        overflow-wrap: anywhere;
    }

    .laporan-detail .tile-blue   { background: var(--nz-primary-soft); }
    .laporan-detail .tile-blue strong   { color: var(--nz-primary); }
    .laporan-detail .tile-green  { background: var(--nz-green-soft); }
    .laporan-detail .tile-green strong  { color: var(--nz-green-dk); }

    /* ===== Badge ===== */
    .laporan-detail .badge {
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .laporan-detail .badge.bg-success {
        background-color: #e0f4e8 !important;
        color: #1d7a47 !important;
    }

    .laporan-detail .badge.bg-secondary {
        background-color: #eceff4 !important;
        color: #5b6a7d !important;
    }

    /* ===== Tombol ===== */
    .laporan-detail .btn {
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        padding: 0.58rem 1.15rem;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .laporan-detail .btn:focus-visible {
        box-shadow: 0 0 0 0.2rem rgba(26, 95, 184, 0.25);
    }

    .laporan-detail .btn-primary {
        background: var(--nz-primary);
        border-color: var(--nz-primary);
        color: #fff;
    }

    .laporan-detail .btn-primary:hover,
    .laporan-detail .btn-primary:focus,
    .laporan-detail .btn-primary:active {
        background: var(--nz-primary-dk);
        border-color: var(--nz-primary-dk);
        color: #fff;
    }

    .laporan-detail .btn-secondary {
        background: var(--nz-mist);
        border-color: var(--nz-line);
        color: var(--nz-text);
    }

    .laporan-detail .btn-secondary:hover,
    .laporan-detail .btn-secondary:focus,
    .laporan-detail .btn-secondary:active {
        background: #e6ecf5;
        border-color: #d3dcea;
        color: var(--nz-ink);
    }

    /* ===== Responsif ===== */
    @media (max-width: 767px) {
        .laporan-detail .page-title { padding: 16px 18px; }
        .laporan-detail .page-title h3 { font-size: 22px; }
        .laporan-detail .card-header { padding: 16px 18px; }
        .laporan-detail .card-body { padding: 18px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .laporan-detail .btn { transition: none; }
    }
</style>

<div class="page-heading laporan-detail">

    <div class="page-title">
        <div class="row">
            <div class="col-12">
                <h3>Detail Laporan Nasabah</h3>
                <p class="text-subtitle text-muted">
                    Informasi lengkap data nasabah BUMDesma Tarub LKD.
                </p>
            </div>
        </div>
    </div>


    <section class="section">

        {{-- DATA NASABAH --}}
        <div class="card card-nasabah">

            <div class="card-header">
                <h4 class="card-title">Data Nasabah</h4>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">No. Nasabah</th>
                                <td>{{ $nasabah->no_nasabah ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>{{ $nasabah->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>NIK</th>
                                <td>{{ $nasabah->nik ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Pekerjaan</th>
                                <td>{{ $nasabah->pekerjaan ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Kelompok</th>
                                <td>{{ $nasabah->kelompok->nama_kelompok ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Desa</th>
                                <td>{{ $nasabah->desa ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $nasabah->alamat ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Keterangan</th>
                                <td>{{ $nasabah->keterangan ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                </div>
            </div>

        </div>


        {{-- INFORMASI KELOMPOK --}}
        <div class="card card-kelompok">

            <div class="card-header">
                <h4 class="card-title">Informasi Kelompok</h4>
            </div>

            <div class="card-body">

                @if($nasabah->kelompok)

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="info-tile tile-blue">
                                <strong>Nama Kelompok/Ketua</strong>
                                <p>{{ $nasabah->kelompok->nama_kelompok }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-tile tile-green">
                                <strong>Desa</strong>
                                <p>{{ $nasabah->kelompok->desa ?? '-' }}</p>
                            </div>
                        </div>

                    </div>

                @else

                    <p class="text-muted mb-0">
                        Nasabah belum memiliki kelompok.
                    </p>

                @endif

            </div>

        </div>


        {{-- TOMBOL --}}
        <div class="d-flex gap-2">

            <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

        </div>

    </section>

</div>

@endsection
