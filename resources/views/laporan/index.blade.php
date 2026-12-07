@extends('layouts.app')

@section('title', 'Laporan')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    /* ===== Palet (sama dengan halaman Detail Kelompok) ===== */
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

    .laporan-page {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--nz-text);
    }

    /* ===== Panel judul ===== */
    .laporan-page .laporan-head {
        padding: 20px 26px;
        background: #eef4fd;
        border: 1px solid #d9e6f8;
        border-radius: 16px;
        box-shadow: inset 6px 0 0 var(--nz-primary);
    }

    .laporan-page .laporan-head h3 {
        margin-bottom: 4px;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--nz-ink);
    }

    .laporan-page .laporan-head .text-muted {
        font-size: 14px;
        color: var(--nz-muted) !important;
    }

    /* ===== Kartu ===== */
    .laporan-page .card {
        border: 1px solid var(--nz-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(26, 95, 184, 0.06) !important;
        overflow: hidden;
    }

    .laporan-page .card > .card-header {
        background: #fff;
        border-bottom: 1px solid var(--nz-line);
        padding: 20px 26px;
    }

    .laporan-page .card > .card-header h5 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: var(--nz-ink);
    }

    .laporan-page .card > .card-header small {
        color: var(--nz-muted) !important;
        font-size: 13px;
    }

    .laporan-page .card > .card-body {
        padding: 26px;
    }

    .laporan-page .card-nasabah  { border-top: 4px solid var(--nz-violet) !important; }
    .laporan-page .card-kelompok { border-top: 4px solid var(--nz-green) !important; }

    .laporan-page .card-nasabah > .card-header h5::before {
        content: "";
        display: inline-block;
        width: 10px;
        height: 10px;
        margin-right: 10px;
        border-radius: 50%;
        background: var(--nz-violet);
        box-shadow: 0 0 0 4px var(--nz-violet-soft);
    }

    .laporan-page .card-kelompok > .card-header h5::before {
        content: "";
        display: inline-block;
        width: 10px;
        height: 10px;
        margin-right: 10px;
        border-radius: 50%;
        background: var(--nz-green);
        box-shadow: 0 0 0 4px var(--nz-green-soft);
    }

    /* ===== Kartu statistik ===== */
    .laporan-page .stat-card .card-body {
        padding: 20px 24px;
    }

    .laporan-page .stat-card.stat-blue   { background: var(--nz-primary-soft); border: 0; }
    .laporan-page .stat-card.stat-violet { background: var(--nz-violet-soft); border: 0; }

    .laporan-page .stat-card p {
        font-size: 12.5px;
        font-weight: 600;
    }

    .laporan-page .stat-blue p   { color: var(--nz-primary) !important; }
    .laporan-page .stat-violet p { color: var(--nz-violet) !important; }

    .laporan-page .stat-card h3 {
        font-size: 26px;
        font-weight: 800;
        color: var(--nz-ink);
    }

    .laporan-page .stat-icon {
        display: inline-grid;
        place-items: center;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #fff;
        padding: 0 !important;
    }

    .laporan-page .stat-blue .stat-icon i   { color: var(--nz-primary) !important; }
    .laporan-page .stat-violet .stat-icon i { color: var(--nz-violet) !important; }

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

    /* tombol aksi kecil di tabel */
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

    .btn-sm.btn-outline-primary {
        background: var(--nz-primary-soft);
        color: var(--nz-primary);
    }

    .btn-sm.btn-outline-primary:hover {
        background: var(--nz-primary);
        color: #fff;
    }

    /* ===== Form (modal) ===== */
    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--nz-text);
        margin-bottom: 6px;
    }

    .form-select {
        border: 1px solid #d3dcea;
        border-radius: 10px;
        padding: 0.62rem 0.9rem;
        font-size: 14px;
        color: var(--nz-ink);
    }

    .form-select:focus {
        border-color: var(--nz-primary);
        box-shadow: 0 0 0 0.22rem rgba(26, 95, 184, 0.15);
    }

    /* ===== Tabel ===== */
    .laporan-page .table-responsive {
        border: 1px solid var(--nz-line);
        border-radius: 12px;
    }

    .laporan-page .table {
        --bs-table-striped-bg: #f6f9fd;
        --bs-table-hover-bg: #eef4fc;
        margin-bottom: 0;
        color: var(--nz-text);
    }

    .laporan-page .table thead th {
        background: #eaf1fb;
        color: var(--nz-primary-dk);
        font-size: 13px;
        font-weight: 700;
        padding: 14px 16px;
        border-bottom: 1px solid #d6e3f6;
        white-space: nowrap;
    }

    .laporan-page .table tbody td {
        padding: 14px 16px;
        font-size: 13.5px;
        vertical-align: middle;
        border-bottom: 1px solid #edf1f7;
        font-variant-numeric: tabular-nums;
    }

    .laporan-page .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .laporan-page .table-striped > tbody > tr:hover > * {
        background-color: var(--bs-table-hover-bg);
        color: var(--nz-text);
    }

    /* kolom nomor & no. nasabah */
    .laporan-page .table th:nth-child(1),
    .laporan-page .table td:nth-child(1) {
        text-align: center;
        color: var(--nz-muted);
        font-weight: 600;
    }

    .laporan-page .tbl-nasabah td:nth-child(2) {
        font-weight: 600;
        color: var(--nz-primary-dk);
        white-space: nowrap;
    }

    .laporan-page .tbl-nasabah td:nth-child(3),
    .laporan-page .tbl-kelompok td:nth-child(2) {
        color: var(--nz-ink);
    }

    /* jumlah pengajuan = hijau, tanggal pencairan = ungu */
    .laporan-page .tbl-nasabah thead th:nth-child(6),
    .laporan-page .tbl-kelompok thead th:nth-child(5) {
        background: var(--nz-green-soft);
        color: var(--nz-green-dk);
        text-align: right;
    }

    .laporan-page .tbl-nasabah td:nth-child(6),
    .laporan-page .tbl-kelompok td:nth-child(5),
    .laporan-page .tbl-nasabah td:nth-child(6) span,
    .laporan-page .tbl-kelompok td:nth-child(5) span {
        text-align: right;
        white-space: nowrap;
        font-weight: 700;
        color: var(--nz-green-dk);
    }

    .laporan-page .tbl-nasabah thead th:nth-child(7) {
        background: var(--nz-violet-soft);
        color: var(--nz-violet);
    }

    .laporan-page .tbl-nasabah td:nth-child(7) {
        font-weight: 500;
        color: var(--nz-violet);
        white-space: nowrap;
    }

    .laporan-page .table tbody td[colspan] {
        padding: 40px 16px;
        text-align: center;
        font-weight: 500;
        color: var(--nz-muted);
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

    /* ===== Alert (modal) ===== */
    .alert {
        border: 0;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 14px;
    }

    .alert-info {
        background: var(--nz-primary-soft);
        color: var(--nz-primary-dk);
        font-weight: 500;
    }

    /* ===== Modal ===== */
    #modalCetak .modal-content {
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        border-radius: 16px;
        border-top: 4px solid var(--nz-primary) !important;
        overflow: hidden;
    }

    #modalCetak .modal-header,
    #modalCetak .modal-footer {
        border-color: var(--nz-line);
        padding: 18px 24px;
    }

    #modalCetak .modal-title {
        font-size: 17px;
        color: var(--nz-ink);
    }

    #modalCetak .modal-title .bi {
        color: var(--nz-primary);
    }

    #modalCetak .modal-body {
        padding: 24px;
        color: var(--nz-text);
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
        .laporan-page .laporan-head {
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px 18px;
        }

        .laporan-page .laporan-head h3 {
            font-size: 22px;
        }

        .laporan-page .card > .card-body { padding: 18px; }
        .laporan-page .card > .card-header { padding: 16px 18px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .btn { transition: none; }
    }
</style>

<div class="container-fluid laporan-page">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 laporan-head">

        <div>
            <h3 class="fw-bold">Laporan</h3>
            <p class="text-muted mb-0">
                Rekapitulasi data nasabah dan kelompok BUMDesma Tarub LKD
            </p>
        </div>

        <button type="button" class="btn btn-primary"
                data-bs-toggle="modal" data-bs-target="#modalCetak">
            <i class="bi bi-printer me-1"></i>
            Cetak Laporan
        </button>

    </div>


    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card stat-card stat-blue h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Total Nasabah</p>
                            <h3 class="mb-0">{{ $totalNasabah }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card stat-card stat-violet h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Total Kelompok</p>
                            <h3 class="mb-0">{{ $totalKelompok }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-diagram-3 fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    {{-- DATA NASABAH --}}
    <div class="card card-nasabah mb-4">

        <div class="card-header">
            <h5>Rekapitulasi Data Nasabah</h5>
            <small class="text-muted">
                Rekap data nasabah, jumlah pengajuan, dan pencairan
            </small>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped align-middle tbl-nasabah">

                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>No. Nasabah</th>
                            <th>Nama Nasabah</th>
                            <th>Kelompok</th>
                            <th>Desa</th>
                            <th>Jumlah Pengajuan</th>
                            <th>Tanggal Pencairan</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        
@forelse($nasabah as $item)
    @php
        $totalPengajuan = $item->riwayatPengajuan->sum('nominal_pengajuan');
    @endphp

    <tr>
        <td>{{ $nasabah->firstItem() + $loop->index }}</td>

        <td>{{ $item->no_nasabah ?? '-' }}</td>

        <td><strong>{{ $item->nama }}</strong></td>

        <td>
            @if($item->kelompok)
                <span class="badge bg-primary">
                    {{ $item->kelompok->nama_kelompok }}
                </span>
            @else
                -
            @endif
        </td>

        <td>{{ $item->desa ?? '-' }}</td>

        <td>
            @if($totalPengajuan > 0)
                <span>
                    Rp {{ number_format($totalPengajuan, 0, ',', '.') }}
                </span>
            @else
                -
            @endif
        </td>

        <td>
            @forelse($item->riwayatPengajuan as $riwayat)
                <div class="mb-1">
                    {{ $riwayat->tanggal_pencairan
                        ? \Carbon\Carbon::parse($riwayat->tanggal_pencairan)->locale('id')->translatedFormat('d F Y')
                        : '-' }}
                </div>
            @empty
                -
            @endforelse
        </td>

        <td>
            <a href="{{ route('admin.laporan.show', $item->id) }}"
               class="btn btn-sm btn-outline-primary"
               title="Lihat Detail">
                <i class="bi bi-eye"></i>
            </a>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8">Belum ada data nasabah.</td>
    </tr>
@endforelse

                    </tbody>

                </table>
            </div>

            @if($nasabah->hasPages())
                <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <small class="text-muted">
                        Menampilkan
                        <strong>{{ $nasabah->firstItem() ?? 0 }}</strong>
                        sampai
                        <strong>{{ $nasabah->lastItem() ?? 0 }}</strong>
                        dari
                        <strong>{{ $nasabah->total() }}</strong>
                        data nasabah
                    </small>

                    <div>{{ $nasabah->links('pagination::bootstrap-5') }}</div>
                </div>
            @endif

        </div>
    </div>


    {{-- DATA KELOMPOK --}}
    <div class="card card-kelompok mb-4">

        <div class="card-header">
            <h5>Rekapitulasi Data Kelompok</h5>
            <small class="text-muted">
                Rekap data kelompok, jumlah anggota, dan total pengajuan
            </small>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped align-middle tbl-kelompok">

                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Kelompok</th>
                            <th>Desa</th>
                            <th>Jumlah Anggota</th>
                            <th>Jumlah Pengajuan</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kelompok as $item)

                            @php
                                $jumlahPengajuan = $item->nasabah->sum(function ($nasabah) {
                                    return $nasabah->riwayatPengajuan->sum('nominal_pengajuan');
                                });
                            @endphp

                            <tr>
                                <td>{{ $kelompok->firstItem() + $loop->index }}</td>

                                <td><strong>{{ $item->nama_kelompok }}</strong></td>

                                <td>{{ $item->desa ?? '-' }}</td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $item->nasabah_count }} orang
                                    </span>
                                </td>

                                <td>
                                    @if($jumlahPengajuan > 0)
                                        <span>
                                            Rp {{ number_format($jumlahPengajuan, 0, ',', '.') }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.kelompok.show', $item->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6">Belum ada data kelompok.</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            @if($kelompok->hasPages())
                <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <small class="text-muted">
                        Menampilkan
                        <strong>{{ $kelompok->firstItem() ?? 0 }}</strong>
                        sampai
                        <strong>{{ $kelompok->lastItem() ?? 0 }}</strong>
                        dari
                        <strong>{{ $kelompok->total() }}</strong>
                        data kelompok
                    </small>

                    <div>{{ $kelompok->links('pagination::bootstrap-5') }}</div>
                </div>
            @endif

        </div>
    </div>

</div>


{{-- MODAL CETAK LAPORAN --}}
<div class="modal fade" id="modalCetak" tabindex="-1"
     aria-labelledby="modalCetakLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalCetakLabel">
                    <i class="bi bi-printer me-2"></i>
                    Cetak Laporan
                </h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.laporan.print') }}" method="GET" target="_blank">

                <div class="modal-body">

                    <p class="mb-3">
                        Pilih tahun berdasarkan
                        <strong>tanggal pencairan</strong>
                        yang ingin digunakan untuk laporan.
                    </p>

                    <label for="tahun" class="form-label">Tahun Laporan</label>

                    <select name="tahun" id="tahun" class="form-select" required>
                        <option value="">-- Pilih Tahun --</option>

                        @forelse($tahunTersedia as $tahun)
                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                        @empty
                            <option value="" disabled>
                                Belum ada data tahun pencairan
                            </option>
                        @endforelse
                    </select>

                    <div class="alert alert-info mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Laporan akan menampilkan data nasabah
                        berdasarkan <strong>tahun tanggal pencairan</strong>.
                        Data dengan tanggal pencairan di luar tahun
                        yang dipilih tidak akan ditampilkan.
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-printer me-1"></i>
                        Cetak Laporan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
