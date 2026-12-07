@extends('layouts.app')

@section('title', 'Detail Nasabah')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    /* ===== Palet biru ===== */
    :root {
        --nz-primary: #1A5FB8;
        --nz-primary-dk: #124a94;
        --nz-primary-soft: #e3edfa;
        --nz-primary-soft-2: #d2e1f7;
        --nz-ink: #1a2c42;
        --nz-text: #34465c;
        --nz-muted: #5f6f82;
        --nz-line: #e2e8f0;
        --nz-mist: #f2f5fa;
    }

    .page-heading,
    .page-content {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--nz-text);
    }

    /* ===== Judul halaman ===== */
    .page-heading h3 {
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--nz-ink);
    }

    .page-heading .text-muted,
    .page-heading .text-subtitle {
        font-size: 14px;
        color: var(--nz-muted) !important;
    }

    .breadcrumb-item a {
        color: var(--nz-primary);
        font-weight: 500;
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: var(--nz-primary-dk);
    }

    .breadcrumb-item.active {
        color: var(--nz-muted);
    }

    /* ===== Kartu ===== */
    .page-heading .card,
    .page-content .card {
        border: 1px solid var(--nz-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(26, 95, 184, 0.06);
        margin-bottom: 1.25rem;
        overflow: hidden;
    }

    .page-heading .card-header,
    .page-content .card-header {
        background: #fff;
        border-bottom: 1px solid var(--nz-line);
        padding: 20px 26px;
    }

    .card-header h4,
    .card-header .card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: var(--nz-ink);
    }

    .card-header .bi {
        color: var(--nz-primary);
    }

    .page-heading .card-body,
    .page-content .card-body {
        padding: 26px;
    }

    /* ===== Tombol ===== */
    .btn {
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        padding: 0.58rem 1.15rem;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .btn:focus-visible {
        box-shadow: 0 0 0 0.2rem rgba(26, 95, 184, 0.25);
    }

    .btn-primary {
        background: var(--nz-primary);
        border-color: var(--nz-primary);
        color: #fff;
    }

    .btn-primary:hover,
    .btn-primary:focus,
    .btn-primary:active {
        background: var(--nz-primary-dk);
        border-color: var(--nz-primary-dk);
        color: #fff;
    }

    /* tombol Import Excel: hijau zamrud, beda dari tombol Tambah Nasabah yang biru */
    .btn-success {
        background: #1e9e6a;
        border: 1px solid #1e9e6a;
        color: #fff;
    }

    .btn-success:hover,
    .btn-success:focus,
    .btn-success:active {
        background: #157a52;
        border-color: #157a52;
        color: #fff;
    }

    .btn-secondary {
        background: var(--nz-mist);
        border-color: var(--nz-line);
        color: var(--nz-text);
    }

    .btn-secondary:hover,
    .btn-secondary:focus,
    .btn-secondary:active {
        background: #e6ecf5;
        border-color: #d3dcea;
        color: var(--nz-ink);
    }

    .btn-warning {
        background: #f2a93b;
        border-color: #f2a93b;
        color: #4a2f00;
    }

    .btn-warning:hover,
    .btn-warning:focus,
    .btn-warning:active {
        background: #e49a2b;
        border-color: #e49a2b;
        color: #4a2f00;
    }

    /* tombol aksi kecil di tabel (detail, edit, hapus) */
    .btn.btn-sm {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 9px;
        font-size: 15px;
    }

    .btn-sm.btn-info {
        background: var(--nz-primary-soft);
        color: var(--nz-primary);
    }

    .btn-sm.btn-info:hover {
        background: var(--nz-primary);
        color: #fff;
    }

    .btn-sm.btn-warning {
        background: #fdeccc;
        color: #9a5f00;
    }

    .btn-sm.btn-warning:hover {
        background: #f2a93b;
        color: #4a2f00;
    }

    .btn-sm.btn-danger {
        background: #fde6e6;
        color: #c0392b;
    }

    .btn-sm.btn-danger:hover {
        background: #d9453a;
        color: #fff;
    }

    /* ===== Form ===== */
    .form-label,
    .page-content .card-body label,
    .page-heading .card-body label {
        font-size: 13px;
        font-weight: 600;
        color: var(--nz-text);
        margin-bottom: 6px;
    }

    .form-control,
    .form-select {
        border: 1px solid #d3dcea;
        border-radius: 10px;
        padding: 0.62rem 0.9rem;
        font-size: 14px;
        color: var(--nz-ink);
        background-color: #fff;
    }

    .form-control::placeholder {
        color: #98a5b6;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--nz-primary);
        box-shadow: 0 0 0 0.22rem rgba(26, 95, 184, 0.15);
    }

    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #d9453a;
    }

    input[type="file"].form-control::file-selector-button {
        margin: -0.62rem 0.9rem -0.62rem -0.9rem;
        padding: 0.62rem 1rem;
        border: 0;
        border-right: 1px solid #d3dcea;
        background: var(--nz-primary-soft);
        color: var(--nz-primary);
        font-weight: 600;
    }

    input[type="file"].form-control:hover:not(:disabled):not([readonly])::file-selector-button {
        background: var(--nz-primary-soft-2);
    }

    /* ===== Tabel ===== */
    .table-responsive {
        border: 1px solid var(--nz-line);
        border-radius: 12px;
    }

    .table {
        --bs-table-striped-bg: #f6f9fd;
        --bs-table-hover-bg: #eef4fc;
        margin-bottom: 0;
        color: var(--nz-text);
    }

    .table thead th {
        background: #eaf1fb;
        color: var(--nz-primary-dk);
        font-size: 13px;
        font-weight: 700;
        padding: 14px 16px;
        border-bottom: 1px solid #d6e3f6;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 14px 16px;
        font-size: 13.5px;
        vertical-align: middle;
        border-bottom: 1px solid #edf1f7;
        font-variant-numeric: tabular-nums;
    }

    .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .table-striped > tbody > tr:hover > * {
        background-color: var(--bs-table-hover-bg);
        color: var(--nz-text);
    }

    /* tabel detail (show): label kiri, isi kanan */
    .table-borderless > tbody > tr > th,
    .table-borderless > tbody > tr > td {
        padding: 12px 8px;
        font-size: 14px;
        border-bottom: 1px dashed var(--nz-line);
    }

    .table-borderless > tbody > tr:last-child > th,
    .table-borderless > tbody > tr:last-child > td {
        border-bottom: 0;
    }

    .table-borderless > tbody > tr > th {
        color: var(--nz-muted);
        font-weight: 600;
    }

    .table-borderless > tbody > tr > td {
        color: var(--nz-ink);
        font-weight: 500;
    }

    /* ===== Badge ===== */
    .badge {
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge.bg-primary {
        background-color: var(--nz-primary-soft) !important;
        color: var(--nz-primary) !important;
    }

    .badge.bg-info {
        background-color: #dcecfb !important;
        color: #135a8f !important;
    }

    .badge.bg-success {
        background-color: #e0f4e8 !important;
        color: #1d7a47 !important;
    }

    .badge.bg-warning {
        background-color: #fdeccc !important;
        color: #8a5300 !important;
    }

    .badge.bg-danger {
        background-color: #fde6e6 !important;
        color: #b4332b !important;
    }

    .badge.bg-secondary {
        background-color: #eceff4 !important;
        color: #5b6a7d !important;
    }

    /* ===== Peringatan ===== */
    .alert {
        border: 0;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 14px;
    }

    .alert-danger {
        background: #fde8e8;
        color: #8f2a24;
    }

    .alert-info {
        background: var(--nz-primary-soft);
        color: var(--nz-primary-dk);
    }

    /* ===== Pagination ===== */
    .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .pagination .page-link {
        border: 1px solid var(--nz-line);
        border-radius: 9px !important;
        color: var(--nz-primary);
        font-size: 13px;
        font-weight: 600;
        padding: 7px 13px;
    }

    .pagination .page-link:hover {
        background: var(--nz-primary-soft);
        border-color: var(--nz-primary-soft-2);
        color: var(--nz-primary-dk);
    }

    .pagination .page-item.active .page-link {
        background: var(--nz-primary);
        border-color: var(--nz-primary);
        color: #fff;
    }

    .pagination .page-item.disabled .page-link {
        background: var(--nz-mist);
        color: #9aa7b8;
    }

    /* ===== Responsif ===== */
    @media (max-width: 767px) {
        .page-heading h3 {
            font-size: 22px;
        }

        .page-heading .d-flex.justify-content-between {
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-heading .card-header,
        .page-content .card-header {
            padding: 16px 18px;
        }

        .page-heading .card-body,
        .page-content .card-body {
            padding: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .btn {
            transition: none;
        }
    }
</style>

<style>
    /* ===== Warna tambahan (natural colorful, biru tetap utama) ===== */
    :root {
        --nz-green: #1e9e6a;
        --nz-green-dk: #157a52;
        --nz-green-soft: #e0f4ea;
        --nz-violet: #6d4bb5;
        --nz-violet-soft: #ece6f9;
        --nz-amber: #f2a93b;
        --nz-amber-soft: #fdf0d6;
        --nz-coral: #e8664f;
    }

    /* ===== Khusus halaman Detail Nasabah ===== */

    /* panel judul + breadcrumb */
    .page-heading > .page-title {
        margin-bottom: 1.25rem !important;
        padding: 20px 26px;
        background: #eef4fd;
        border: 1px solid #d9e6f8;
        border-radius: 16px;
        box-shadow: inset 6px 0 0 var(--nz-primary);
    }

    .page-heading > .page-title h3 {
        margin-bottom: 4px;
    }

    .page-heading > .page-title .text-subtitle {
        margin-bottom: 0;
    }

    .breadcrumb {
        margin-bottom: 0;
        padding: 0;
        background: transparent;
        font-size: 13.5px;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        color: #9fb0c6;
    }

    /* kartu: garis atas biru (data) dan hijau (riwayat) */
    .section > .card:nth-child(1) {
        border-top: 4px solid var(--nz-primary);
    }

    .section > .card:nth-child(2) {
        border-top: 4px solid var(--nz-green);
    }

    /* ikon di judul kartu jadi kotak berwarna */
    .card-header .card-title .bi {
        display: inline-grid;
        place-items: center;
        width: 36px;
        height: 36px;
        margin-right: 12px !important;
        border-radius: 10px;
        font-size: 17px;
    }

    .section > .card:nth-child(1) .card-title .bi {
        background: var(--nz-primary-soft);
        color: var(--nz-primary);
    }

    .section > .card:nth-child(2) .card-title .bi {
        background: var(--nz-green-soft);
        color: var(--nz-green-dk);
    }

    /* tabel detail: titik warna di depan tiap label */
    .table-borderless > tbody > tr > th {
        white-space: nowrap;
    }

    .table-borderless > tbody > tr > th::before {
        content: "";
        display: inline-block;
        width: 8px;
        height: 8px;
        margin-right: 10px;
        border-radius: 50%;
        background: var(--nz-primary);
    }

    .table-borderless > tbody > tr:nth-child(5n+2) > th::before {
        background: var(--nz-green);
    }

    .table-borderless > tbody > tr:nth-child(5n+3) > th::before {
        background: var(--nz-violet);
    }

    .table-borderless > tbody > tr:nth-child(5n+4) > th::before {
        background: var(--nz-amber);
    }

    .table-borderless > tbody > tr:nth-child(5n+5) > th::before {
        background: var(--nz-coral);
    }

    .table-borderless > tbody > tr > td {
        font-weight: 600;
    }

    /* baris tombol Kembali & Edit */
    .card-body > .mt-3 {
        margin-top: 12px !important;
        padding-top: 20px;
        border-top: 1px solid var(--nz-line);
    }

    .card-body > .mt-3 .btn {
        margin-right: 6px;
        padding: 0.6rem 1.3rem;
    }

    .card-body > .mt-3 .btn .bi {
        margin-right: 4px !important;
    }

    .card-body > .mt-3 .btn-warning {
        box-shadow: 0 6px 14px rgba(242, 169, 59, 0.3);
    }

    /* tabel riwayat pengajuan */
    .table-striped thead th:nth-child(1),
    .table-striped tbody td:nth-child(1) {
        width: 56px;
        text-align: center;
        color: var(--nz-muted);
        font-weight: 600;
    }

    .table-striped tbody td:nth-child(2) {
        font-weight: 600;
        color: var(--nz-primary-dk);
        white-space: nowrap;
    }

    .table-striped thead th:nth-child(3) {
        background: var(--nz-violet-soft);
        color: var(--nz-violet);
    }

    .table-striped tbody td:nth-child(3) {
        color: var(--nz-violet);
        font-weight: 500;
        white-space: nowrap;
    }

    .table-striped thead th:nth-child(4),
    .table-striped tbody td:nth-child(4) {
        text-align: right;
        white-space: nowrap;
    }

    .table-striped thead th:nth-child(4) {
        background: var(--nz-green-soft);
        color: var(--nz-green-dk);
    }

    .table-striped tbody td:nth-child(4) {
        font-weight: 700;
        color: var(--nz-green-dk);
    }

    .table-striped thead th:nth-child(6) {
        background: var(--nz-amber-soft);
        color: #8a5300;
    }

    /* kelompok: badge biru lebih tegas */
    .badge.bg-primary {
        background-color: #d9e8fb !important;
        color: #124a94 !important;
    }

    /* info kosong: lebih lega */
    .alert-info {
        padding: 18px 20px;
        font-weight: 500;
    }

    .alert-info .bi {
        font-size: 17px;
        vertical-align: -2px;
    }

    @media (max-width: 767px) {
        .page-heading > .page-title {
            padding: 16px 18px;
        }

        .table-borderless > tbody > tr > th {
            white-space: normal;
        }
    }
</style>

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
