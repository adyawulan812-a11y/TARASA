@extends('layouts.app')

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
    }

    /* ===== Khusus halaman Data Kelompok ===== */
    .container-fluid > .d-flex,
    .container-fluid > .alert,
    .container-fluid > .card {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--nz-text);
    }

    /* panel judul */
    .container-fluid > .d-flex.justify-content-between {
        padding: 20px 26px;
        background: #eef4fd;
        border: 1px solid #d9e6f8;
        border-radius: 16px;
        box-shadow: inset 6px 0 0 var(--nz-primary);
    }

    .container-fluid > .d-flex h3 {
        margin-bottom: 4px;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--nz-ink);
    }

    .container-fluid > .d-flex .text-muted {
        font-size: 14px;
        color: var(--nz-muted) !important;
    }

    .container-fluid > .d-flex > .btn-primary {
        box-shadow: 0 6px 14px rgba(26, 95, 184, 0.25);
    }

    /* pesan sukses */
    .alert-success {
        background: var(--nz-green-soft);
        color: #1d6b42;
        border: 0;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 14px;
        font-weight: 500;
    }

    /* kartu */
    .container-fluid > .card {
        border: 1px solid var(--nz-line);
        border-top: 4px solid var(--nz-primary);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(26, 95, 184, 0.06) !important;
        overflow: hidden;
    }

    .container-fluid > .card > .card-body {
        padding: 26px;
    }

    /* kolom pencarian: input + tombol menyatu */
    .input-group > .form-control {
        border-radius: 10px 0 0 10px;
        padding: 0.7rem 1rem;
        background-color: #fbfcfe;
    }

    .input-group > .form-control:focus {
        background-color: #fff;
        z-index: 3;
    }

    .input-group > .btn {
        border-radius: 0;
        padding: 0.7rem 1.3rem;
    }

    .input-group > .btn:last-child {
        border-radius: 0 10px 10px 0;
    }

    /* tombol Cari hijau (beda dari tombol Tambah yang biru) */
    .input-group > .btn-primary {
        background: var(--nz-green);
        border-color: var(--nz-green);
        color: #fff;
    }

    .input-group > .btn-primary:hover,
    .input-group > .btn-primary:focus,
    .input-group > .btn-primary:active {
        background: var(--nz-green-dk);
        border-color: var(--nz-green-dk);
        color: #fff;
    }

    .input-group > .btn .bi {
        margin-right: 4px;
    }

    /* tabel: garis tipis, tanpa garis vertikal */
    .table-bordered > :not(caption) > * > * {
        border-width: 0 0 1px;
        border-color: #edf1f7;
    }

    .table-bordered > thead > tr > th {
        border-color: #d6e3f6;
    }

    /* kolom per kolom (No, Nama Kelompok/Ketua, Desa, Aksi) */
    .table th:nth-child(1),
    .table td:nth-child(1) {
        text-align: center;
        color: var(--nz-muted);
        font-weight: 600;
    }

    .table td:nth-child(2),
    .table td:nth-child(2) strong {
        color: var(--nz-ink);
        font-weight: 700;
    }

    .table thead th:nth-child(3) {
        background: var(--nz-violet-soft);
        color: var(--nz-violet);
    }

    .table td:nth-child(3) {
        color: var(--nz-violet);
        font-weight: 500;
    }

    .table thead th:nth-child(4) {
        background: var(--nz-amber-soft);
        color: #8a5300;
    }

    .table th:nth-child(4),
    .table td:nth-child(4) {
        text-align: center;
        white-space: nowrap;
    }

    /* tombol Detail & Edit berisi teks (bukan ikon) */
    .table .btn.btn-sm {
        width: auto;
        height: auto;
        padding: 0.42rem 1rem;
        border-radius: 8px;
        font-size: 13px;
        margin: 0 2px;
    }

    /* kondisi data kosong */
    .table tbody td[colspan] {
        padding: 48px 16px;
        text-align: center;
        font-weight: 500;
        font-size: 14px;
        color: var(--nz-muted);
    }

    /* baris info data + pagination */
    .card-body > .d-flex.mt-3 {
        margin-top: 20px !important;
        padding-top: 18px;
        border-top: 1px solid var(--nz-line);
    }

    .card-body > .d-flex.mt-3 .text-muted {
        font-size: 13px;
        color: var(--nz-muted) !important;
    }

    .card-body > .d-flex.mt-3 strong {
        color: var(--nz-ink);
    }

    @media (max-width: 767px) {
        .container-fluid > .d-flex.justify-content-between {
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px 18px;
        }

        .container-fluid > .d-flex h3 {
            font-size: 22px;
        }

        .container-fluid > .card > .card-body {
            padding: 18px;
        }
    }
</style>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Data Kelompok</h3>
        <p class="text-muted mb-0">
            Data kelompok usaha masyarakat
        </p>
    </div>

    <a href="{{ route('admin.kelompok.create') }}"
       class="btn btn-primary">
        + Tambah Kelompok
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body">

        {{-- SEARCH --}}
        <form action="{{ route('admin.kelompok.index') }}"
              method="GET"
              class="mb-3">

            <div class="input-group">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama kelompok, desa, atau ketua..."
                       value="{{ request('search') }}">

                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i>
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('admin.kelompok.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                @endif

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Kelompok/Ketua</th>
                        <th>Desa</th>
                        {{-- <th>Jumlah Anggota</th> --}}
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($kelompok as $item)

                        <tr>
                            <td>{{ $kelompok->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>
                                    {{ $item->nama_kelompok }}
                                </strong>
                            </td>

                            <td>
                                {{ $item->desa }}
                            </td>

                            {{-- <td>
                                <strong>
                                    {{ $item->nasabah_count }}
                                </strong>
                                Orang
                            </td> --}}

                            <td>
                                <a href="{{ route('admin.kelompok.show', $item->id) }}"
                                   class="btn btn-sm btn-info">
                                    Detail
                                </a>

                                <a href="{{ route('admin.kelompok.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                @if(request('search'))
                                    Data kelompok dengan kata
                                    "<strong>{{ request('search') }}</strong>"
                                    tidak ditemukan.
                                @else
                                    Belum ada data kelompok.
                                @endif
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

      {{-- PAGINATION --}}
@if($kelompok->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3">

        <div class="text-muted">
            Menampilkan
            <strong>{{ $kelompok->firstItem() }}</strong>
            -
            <strong>{{ $kelompok->lastItem() }}</strong>
            dari
            <strong>{{ $kelompok->total() }}</strong>
            data
        </div>

        <div>
            {{ $kelompok->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endif
    </div>
</div>
</div>

@endsection
