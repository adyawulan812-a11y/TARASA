@extends('layouts.app')

@section('title', 'Data Nasabah')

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
        --nz-green-soft: #e0f4ea;
        --nz-violet: #6d4bb5;
        --nz-violet-soft: #ece6f9;
        --nz-amber: #f2a93b;
        --nz-amber-soft: #fdf0d6;
    }

    .page-heading,
    .page-content {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--nz-text);
    }

    /* JUDUL HALAMAN */
    .page-heading {
        margin-bottom: 1.25rem;
    }

    .page-heading h3 {
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--nz-ink);
        margin: 0;
    }

    .page-heading .text-muted {
        font-size: 14px;
        color: var(--nz-muted) !important;
    }

    .page-heading > .d-flex.justify-content-between {
        padding: 20px 26px;
        background: #eef4fd;
        border: 1px solid #d9e6f8;
        border-radius: 16px;
        box-shadow: inset 6px 0 0 var(--nz-primary);
    }

    /* KARTU */
    .page-content .card {
        border: 1px solid var(--nz-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(26, 95, 184, 0.06);
        margin-bottom: 1.25rem;
        overflow: hidden;
    }

    .page-content .card-header {
        background: #fff;
        border-bottom: 1px solid var(--nz-line);
        padding: 20px 26px;
    }

    .card-header h4 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: var(--nz-ink);
    }

    .card-header .bi {
        color: var(--nz-primary);
    }

    .page-content .card-body {
        padding: 26px;
    }

    .page-content > .card:first-child {
        background: #fbfdff;
        border-top: 4px solid var(--nz-amber);
    }

    .page-content > .card:nth-child(2) {
        border-top: 4px solid var(--nz-primary);
    }

    .page-content > .card:nth-child(2) .card-header h4::before {
        content: "";
        display: inline-block;
        width: 10px;
        height: 10px;
        margin-right: 10px;
        border-radius: 50%;
        background: var(--nz-green);
        box-shadow: 0 0 0 4px var(--nz-green-soft);
    }

    /* TOMBOL */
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
        box-shadow: 0 6px 14px rgba(26, 95, 184, 0.22);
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
        box-shadow: 0 6px 14px rgba(30, 158, 106, 0.25);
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

    .btn-secondary:hover {
        background: #e6ecf5;
        border-color: #d3dcea;
        color: var(--nz-ink);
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
        background: var(--nz-amber);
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

    /* FORM */
    .form-label,
    .page-content .card-body label {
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

    /* TABEL */
    .table-responsive {
        border: 1px solid var(--nz-line);
        border-radius: 12px;
        scrollbar-width: thin;
        scrollbar-color: #b9c9e3 transparent;
    }

    .table-responsive::-webkit-scrollbar {
        height: 8px;
        width: 8px;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #b9c9e3;
        border-radius: 8px;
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

    /* WARNA KOLOM */
    .table th:nth-child(1),
    .table td:nth-child(1) {
        width: 56px;
        text-align: center;
        color: var(--nz-muted);
        font-weight: 600;
    }

    .table td:nth-child(2) {
        font-weight: 600;
        color: var(--nz-primary-dk);
        white-space: nowrap;
    }

    .table td:nth-child(3),
    .table td:nth-child(5) {
        white-space: nowrap;
    }

    .table td:nth-child(4) {
        font-weight: 700;
        color: var(--nz-ink);
        white-space: nowrap;
    }

    .table td:nth-child(8) {
        min-width: 220px;
        max-width: 300px;
        line-height: 1.5;
    }

    .table th:nth-child(5) {
        background: var(--nz-violet-soft);
        color: var(--nz-violet);
    }

    .table td:nth-child(5) {
        color: var(--nz-violet);
        font-weight: 500;
    }

    .table th:nth-child(11) {
        background: var(--nz-green-soft);
        color: var(--nz-green-dk);
        text-align: right;
    }

    .table td:nth-child(11) {
        text-align: right;
        white-space: nowrap;
        font-weight: 700;
        color: var(--nz-green-dk);
    }

    .table th:nth-child(12) {
        background: var(--nz-amber-soft);
        color: #8a5300;
        text-align: center;
    }

    .table td:nth-child(12) {
        text-align: center;
        white-space: nowrap;
    }

    .table td:nth-child(12) .d-flex {
        justify-content: center;
    }

    .table tbody td[colspan] {
        width: auto;
        padding: 48px 16px;
        text-align: center;
        font-weight: 500;
        font-size: 14px;
        color: var(--nz-muted);
    }

    /* BADGE */
    .badge {
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge.bg-primary {
        background-color: #d9e8fb !important;
        color: #124a94 !important;
    }

    /* PAGINATION */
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

    /* INFORMASI DATA */
    .card-body > .mt-4.d-flex {
        margin-top: 20px !important;
        padding-top: 18px;
        border-top: 1px solid var(--nz-line);
    }

    .card-body > .mt-4.d-flex small {
        font-size: 13px;
        color: var(--nz-muted) !important;
    }

    .card-body > .mt-4.d-flex strong {
        color: var(--nz-ink);
    }

    /* HEADER STICKY */
    @media (min-width: 992px) {
        .table-responsive {
            max-height: 68vh;
        }

        .table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
        }
    }

    /* RESPONSIF */
    @media (max-width: 767px) {
        .page-heading h3 {
            font-size: 22px;
        }

        .page-heading > .d-flex.justify-content-between {
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px 18px;
        }

        .page-content .card-header {
            padding: 16px 18px;
        }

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

{{-- JUDUL HALAMAN --}}
<div class="page-heading">

    <div class="d-flex justify-content-between align-items-center">

        <div>
            <h3>Data Nasabah</h3>

            <p class="text-muted">
                Database Nasabah BUMDesma Tarub LKD
            </p>
        </div>

        @if(Auth::check() && Auth::user()->role === 'admin')

            <div class="d-flex align-items-center gap-2 flex-wrap">

                {{-- TAMBAH NASABAH --}}
                <a href="{{ route('admin.nasabah.create') }}"
                   class="btn btn-primary">

                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Nasabah

                </a>

                {{-- IMPORT EXCEL --}}
                <a href="{{ route('admin.nasabah.import.form') }}"
                   class="btn btn-success">

                    <i class="bi bi-file-earmark-excel me-1"></i>
                    Import Excel

                </a>

            </div>

        @endif

    </div>

</div>

<div class="page-content">

    {{-- FILTER DAN PENCARIAN --}}
    <div class="card">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.nasabah.index') }}">

                <div class="row">

                    {{-- CARI NASABAH --}}
                    <div class="col-md-5 mb-3">

                        <label>Cari Nasabah</label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Nama / NIK / No Nasabah"
                            value="{{ request('search') }}"
                        >

                    </div>

                    {{-- FILTER DESA --}}
                    <div class="col-md-3 mb-3">

                        <label>Desa</label>

                        <select name="desa" class="form-select">

                            <option value="">
                                Semua Desa
                            </option>

                            @foreach($desa as $item)

                                <option value="{{ $item }}"
                                    {{ request('desa') == $item ? 'selected' : '' }}>

                                    {{ $item }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- TOMBOL CARI --}}
                    <div class="col-md-2 mb-3 d-flex align-items-end">

                        <button type="submit" class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>
                            Cari

                        </button>

                    </div>

                    {{-- RESET FILTER --}}
                    <div class="col-md-2 mb-3 d-flex align-items-end">

                        <a href="{{ route('admin.nasabah.index') }}"
                           class="btn btn-secondary w-100">

                            <i class="bi bi-arrow-counterclockwise"></i>
                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- TABEL DATA NASABAH --}}
    <div class="card">

        <div class="card-header">

            <h4>Daftar Nasabah</h4>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>No Nasabah</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Tanggal Pencairan Terakhir</th>
                            <th>Pekerjaan</th>
                            <th>Ahli Waris</th>
                            <th>Alamat</th>
                            <th>Desa</th>
                            <th>Kelompok</th>
                            <th>Total Dana Diajukan</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($nasabah as $item)

                            @php
                                $riwayatTerakhir = $item->riwayatPengajuan->first();

                                $totalDana = $item->riwayatPengajuan
                                    ->sum('nominal_pengajuan');
                            @endphp

                            <tr>

                                {{-- NOMOR --}}
                                <td>
                                    {{ $nasabah->firstItem() + $loop->index }}
                                </td>

                                {{-- NO NASABAH --}}
                                <td>
                                    {{ $item->no_nasabah }}
                                </td>

                                {{-- NIK --}}
                                <td>
                                    {{ $item->nik }}
                                </td>

                                {{-- NAMA --}}
                                <td>
                                    {{ $item->nama }}
                                </td>

                                {{-- TANGGAL PENCAIRAN TERAKHIR --}}
                                <td>

                                    @if($riwayatTerakhir && $riwayatTerakhir->tanggal_pencairan)

                                        {{ \Carbon\Carbon::parse($riwayatTerakhir->tanggal_pencairan)
                                            ->locale('id')
                                            ->translatedFormat('d F Y') }}

                                    @else

                                        <span class="text-muted">-</span>

                                    @endif

                                </td>

                                {{-- PEKERJAAN --}}
                                <td>
                                    {{ $item->pekerjaan ?? '-' }}
                                </td>

                                {{-- AHLI WARIS --}}
                                <td>
                                    {{ $item->ahli_waris ?? '-' }}
                                </td>

                                {{-- ALAMAT --}}
                                <td>
                                    {{ $item->alamat ?? '-' }}
                                </td>

                                {{-- DESA --}}
                                <td>
                                    {{ $item->desa ?? '-' }}
                                </td>

                                {{-- KELOMPOK --}}
                                <td>

                                    @if($item->kelompok)

                                        <span class="badge bg-primary">
                                            {{ $item->kelompok->nama_kelompok }}
                                        </span>

                                    @else

                                        <span class="text-muted">-</span>

                                    @endif

                                </td>

                                {{-- TOTAL DANA DIAJUKAN --}}
                                <td>
                                    Rp{{ number_format($totalDana, 0, ',', '.') }}
                                </td>

                                {{-- AKSI --}}
                                <td>

                                    <div class="d-flex gap-1">

                                        {{-- DETAIL --}}
                                        <a
                                            href="{{ route('admin.nasabah.show', $item->id) }}"
                                            class="btn btn-sm btn-info"
                                            title="Detail"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        @if(Auth::check() && Auth::user()->role === 'admin')

                                            {{-- EDIT --}}
                                            <a
                                                href="{{ route('admin.nasabah.edit', $item->id) }}"
                                                class="btn btn-sm btn-warning"
                                                title="Edit"
                                            >
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            {{-- HAPUS --}}
                                            <form
                                                action="{{ route('admin.nasabah.destroy', $item->id) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus nasabah {{ $item->nama }}? Data nasabah yang dihapus tidak dapat dikembalikan.')"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="12" class="text-center">

                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                                    Data nasabah belum tersedia.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- INFORMASI DATA DAN PAGINATION --}}
            <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">

                <small class="text-muted">

                    Menampilkan

                    <strong>{{ $nasabah->firstItem() ?? 0 }}</strong>

                    sampai

                    <strong>{{ $nasabah->lastItem() ?? 0 }}</strong>

                    dari

                    <strong>{{ $nasabah->total() }}</strong>

                    data

                </small>

                <div>
                    {{ $nasabah->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
