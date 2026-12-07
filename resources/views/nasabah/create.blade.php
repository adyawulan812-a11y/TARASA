@extends('layouts.app')

@section('title', 'Tambah Nasabah')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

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
        --nz-green: #1e9e6a;
        --nz-green-dk: #157a52;
        --nz-violet: #6d4bb5;
        --nz-amber: #f2a93b;
    }

    .page-heading,
    .page-content {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--nz-text);
    }

    .page-heading {
        margin-bottom: 1.25rem;
        padding: 20px 26px;
        background: #eef4fd;
        border: 1px solid #d9e6f8;
        border-radius: 16px;
        box-shadow: inset 6px 0 0 var(--nz-primary);
    }

    .page-heading h3 {
        margin: 0;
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

    .page-content > .card {
        border-top: 4px solid var(--nz-primary);
    }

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
        background-color: #fbfcfe;
    }

    .form-control::placeholder {
        color: #98a5b6;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--nz-primary);
        box-shadow: 0 0 0 0.22rem rgba(26, 95, 184, 0.15);
        background-color: #fff;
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

    textarea.form-control {
        resize: vertical;
        min-height: 96px;
    }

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

    .page-content form label::before {
        content: "";
        display: inline-block;
        width: 8px;
        height: 8px;
        margin-right: 8px;
        border-radius: 50%;
        background: var(--nz-primary);
    }

    .page-content form .row > div:nth-child(4n+2) label::before {
        background: var(--nz-green);
    }

    .page-content form .row > div:nth-child(4n+3) label::before {
        background: var(--nz-violet);
    }

    .page-content form .row > div:nth-child(4n+4) label::before {
        background: var(--nz-amber);
    }

    .page-content form small.text-danger {
        display: block;
        margin-top: 6px;
        font-size: 12.5px;
        font-weight: 500;
        color: #c0392b !important;
    }

    .page-content form > .btn {
        margin-top: 10px;
        padding: 0.65rem 1.5rem;
    }

    .page-content form > .btn-primary {
        box-shadow: 0 6px 14px rgba(26, 95, 184, 0.25);
    }

    .page-content form > .btn-primary .bi {
        margin-right: 4px;
    }

    .pengajuan-info {
        background: #eef7f2;
        border: 1px solid #d5ecdf;
        border-radius: 12px;
        padding: 14px 16px;
        color: #246b49;
        font-size: 13px;
        margin-bottom: 20px;
    }

    @media (max-width: 767px) {
        .page-heading {
            padding: 16px 18px;
        }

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

<div class="page-heading">
    <h3>Tambah Nasabah</h3>
</div>

<div class="page-content">

    <div class="card">

        <div class="card-body">

            <form method="POST" action="{{ route('admin.nasabah.store') }}">

                @csrf

                <div class="row">

                    {{-- NO NASABAH --}}
                    <div class="col-md-6 mb-3">
                        <label>No. Nasabah</label>

                        <input
                            type="text"
                            name="no_nasabah"
                            class="form-control @error('no_nasabah') is-invalid @enderror"
                            value="{{ old('no_nasabah') }}"
                            required
                        >

                        @error('no_nasabah')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- NIK --}}
                    <div class="col-md-6 mb-3">
                        <label>NIK</label>

                        <input
                            type="text"
                            name="nik"
                            class="form-control @error('nik') is-invalid @enderror"
                            value="{{ old('nik') }}"
                            maxlength="16"
                            required
                        >

                        @error('nik')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- NAMA NASABAH --}}
                    <div class="col-md-6 mb-3">
                        <label>Nama Nasabah</label>

                        <input
                            type="text"
                            name="nama"
                            class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama') }}"
                            required
                        >

                        @error('nama')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- KELOMPOK --}}
                    <div class="col-md-6 mb-3">
                        <label>Kelompok</label>

                        <select
                            name="kelompok_id"
                            class="form-select @error('kelompok_id') is-invalid @enderror"
                        >
                            <option value="">-- Pilih Kelompok --</option>

                            @foreach ($kelompok as $item)
                                <option
                                    value="{{ $item->id }}"
                                    {{ old('kelompok_id') == $item->id ? 'selected' : '' }}
                                >
                                    {{ $item->nama_kelompok }}
                                </option>
                            @endforeach
                        </select>

                        @error('kelompok_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- NOMINAL PENGAJUAN --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nominal Pengajuan</label>

                        <input
                            type="number"
                            name="nominal_pengajuan"
                            class="form-control @error('nominal_pengajuan') is-invalid @enderror"
                            value="{{ old('nominal_pengajuan') }}"
                            placeholder="Contoh: 3000000"
                            min="0"
                            step="0.01"
                        >

                        @error('nominal_pengajuan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- TANGGAL PENCAIRAN --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Pencairan</label>

                        <input
                            type="date"
                            name="tanggal_pencairan"
                            class="form-control @error('tanggal_pencairan') is-invalid @enderror"
                            value="{{ old('tanggal_pencairan') }}"
                        >

                        @error('tanggal_pencairan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- AHLI WARIS --}}
                    <div class="col-md-6 mb-3">
                        <label>Ahli Waris</label>

                        <input
                            type="text"
                            name="ahli_waris"
                            class="form-control @error('ahli_waris') is-invalid @enderror"
                            value="{{ old('ahli_waris') }}"
                        >

                        @error('ahli_waris')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- PEKERJAAN --}}
                    <div class="col-md-6 mb-3">
                        <label>Pekerjaan</label>

                        <input
                            type="text"
                            name="pekerjaan"
                            class="form-control"
                            value="{{ old('pekerjaan') }}"
                        >
                    </div>

                    {{-- DESA --}}
                    <div class="col-md-6 mb-3">
                        <label>Desa</label>

                        <input
                            type="text"
                            name="desa"
                            class="form-control"
                            value="{{ old('desa') }}"
                        >
                    </div>

                    {{-- ALAMAT --}}
                    <div class="col-12 mb-3">
                        <label>Alamat</label>

                        <textarea
                            name="alamat"
                            class="form-control"
                            rows="3"
                        >{{ old('alamat') }}</textarea>

                        @error('alamat')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                {{-- INFORMASI RIWAYAT --}}
                <div class="pengajuan-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Data nominal dan tanggal pencairan akan otomatis disimpan
                    sebagai riwayat pengajuan nasabah. Jika belum ada pencairan,
                    bagian tersebut boleh dikosongkan.
                </div>

                {{-- BUTTON --}}
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i>
                    Simpan
                </button>

                <a
                    href="{{ route('admin.nasabah.index') }}"
                    class="btn btn-secondary"
                >
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

@endsection
