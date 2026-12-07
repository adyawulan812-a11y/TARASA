@extends('layouts.app')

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

    .container-fluid {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--nz-text);
    }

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
        margin-bottom: 0;
        font-size: 14px;
        color: var(--nz-muted) !important;
    }

    .btn {
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        padding: .58rem 1.15rem;
        transition: .15s ease;
    }

    .btn-primary {
        background: var(--nz-primary);
        border-color: var(--nz-primary);
        color: #fff;
    }

    .btn-primary:hover {
        background: var(--nz-primary-dk);
        border-color: var(--nz-primary-dk);
        color: #fff;
    }

    .btn-secondary {
        background: var(--nz-mist);
        border-color: var(--nz-line);
        color: var(--nz-text);
    }

    .btn-secondary:hover {
        background: #e6ecf5;
        color: var(--nz-ink);
    }

    .btn-sm {
        width: auto;
        height: auto;
        padding: .42rem 1rem;
        border-radius: 8px;
        font-size: 13px;
    }

    .card {
        border: 1px solid var(--nz-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(26, 95, 184, .06) !important;
        overflow: hidden;
    }

    .card-body {
        padding: 26px;
    }

    .card-header {
        background: #fff;
        border-bottom: 1px solid var(--nz-line);
        padding: 20px 26px;
    }

    .card-header h4,
    .card-header h5 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: var(--nz-ink);
    }

    .card:nth-of-type(1) {
        border-top: 4px solid var(--nz-primary);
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

    .table-bordered > :not(caption) > * > * {
        border-width: 0 0 1px;
        border-color: #edf1f7;
    }

    .table-bordered > thead > tr > th {
        border-color: #d6e3f6;
    }

    .table th:first-child,
    .table td:first-child {
        text-align: center;
        color: var(--nz-muted);
        font-weight: 600;
    }

    .table td:nth-child(2) {
        color: var(--nz-primary-dk);
        font-weight: 600;
        white-space: nowrap;
    }

    .table tbody td[colspan] {
        padding: 40px 16px;
        text-align: center;
        color: var(--nz-muted);
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--nz-text);
        margin-bottom: 6px;
    }

    .form-control {
        border: 1px solid #d3dcea;
        border-radius: 10px;
        padding: .7rem 1rem;
        font-size: 14px;
        color: var(--nz-ink);
        background: #fbfcfe;
    }

    .form-control:focus {
        border-color: var(--nz-primary);
        box-shadow: 0 0 0 .22rem rgba(26, 95, 184, .15);
        background: #fff;
    }

    .input-group-text {
        border: 1px solid #d3dcea;
        border-right: 0;
        border-radius: 10px 0 0 10px;
        background: var(--nz-primary-soft);
        color: var(--nz-primary);
    }

    .input-group > .form-control {
        border-radius: 0 10px 10px 0;
    }

    .alert-info {
        background: var(--nz-primary-soft);
        color: var(--nz-primary-dk);
        border: 0;
        border-radius: 12px;
        padding: 18px 20px;
        font-size: 14px;
    }

    .info-box {
        border-radius: 14px;
        padding: 16px 20px;
        height: 100%;
    }

    .info-box small {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .info-box h5 {
        margin: 0;
        font-size: 20px;
        font-weight: 800;
        color: var(--nz-ink);
        overflow-wrap: anywhere;
    }

    .info-primary {
        background: var(--nz-primary-soft);
    }

    .info-primary small {
        color: var(--nz-primary);
    }

    .info-violet {
        background: var(--nz-violet-soft);
    }

    .info-violet small {
        color: var(--nz-violet);
    }

    .info-green {
        background: var(--nz-green-soft);
    }

    .info-green small {
        color: var(--nz-green-dk);
    }

    .summary-box {
        border-radius: 14px;
        padding: 18px 22px;
        height: 100%;
    }

    .summary-box small {
        font-size: 12.5px;
        font-weight: 600;
    }

    .summary-box h4 {
        margin-top: 5px;
        font-size: 24px;
        font-weight: 800;
        color: var(--nz-ink);
    }

    .summary-blue {
        background: var(--nz-primary-soft);
    }

    .summary-blue small {
        color: var(--nz-primary);
    }

    .summary-green {
        background: var(--nz-green-soft);
    }

    .summary-green small {
        color: var(--nz-green-dk);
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

        .card-body {
            padding: 18px;
        }

        .card-header {
            padding: 16px 18px;
        }
    }
</style>

<div class="container-fluid">

    {{-- JUDUL HALAMAN --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold">
                {{ $kelompok->nama_kelompok }}
            </h3>

            <p class="text-muted">
                Desa {{ $kelompok->desa }}
            </p>
        </div>

        <a href="{{ route('admin.kelompok.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

    </div>


    {{-- INFORMASI KELOMPOK --}}

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="info-box info-primary">
                        <small>Nama Kelompok</small>
                        <h5>{{ $kelompok->nama_kelompok }}</h5>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-box info-violet">
                        <small>Desa</small>
                        <h5>{{ $kelompok->desa }}</h5>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-box info-green">
                        <small>Jumlah Anggota</small>
                        <h5>{{ $kelompok->nasabah->count() }} Orang</h5>
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- ANGGOTA KELOMPOK --}}

    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5>
                <i class="bi bi-people me-2"></i>
                Anggota Kelompok
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Nasabah</th>
                            <th>Nama Nasabah</th>
                            <th>NIK</th>
                            <th>Jumlah Pengajuan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kelompok->nasabah as $nasabah)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $nasabah->no_nasabah ?? '-' }}
                                </td>

                                <td>
                                    {{ $nasabah->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $nasabah->nik ?? '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($nasabah->jumlah_pengajuan ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5">
                                    Belum ada anggota kelompok.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- RIWAYAT PENGAJUAN ANGGOTA --}}

    @php
        $semuaRiwayat = $kelompok->nasabah
            ->flatMap(function ($nasabah) {
                return $nasabah->riwayatPengajuan->map(function ($riwayat) use ($nasabah) {
                    $riwayat->nama_nasabah = $nasabah->nama;
                    $riwayat->no_nasabah = $nasabah->no_nasabah;

                    return $riwayat;
                });
            })
            ->sortByDesc(function ($riwayat) {
                return $riwayat->tanggal_pencairan;
            })
            ->values();

        $totalPengajuan = $semuaRiwayat->count();

        $totalDana = $semuaRiwayat->sum('nominal_pengajuan');
    @endphp


    <div class="card mt-4">

        <div class="card-header">

            <h4 class="card-title">
                <i class="bi bi-clock-history me-2"></i>
                Riwayat Pengajuan Anggota
            </h4>

        </div>

        <div class="card-body">

            {{-- RINGKASAN --}}

            <div class="row mb-4 g-3">

                <div class="col-md-6">
                    <div class="summary-box summary-blue">
                        <small>Total Riwayat Pengajuan</small>

                        <h4>
                            {{ $totalPengajuan }} Pengajuan
                        </h4>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="summary-box summary-green">
                        <small>Total Dana Diajukan</small>

                        <h4>
                            Rp {{ number_format($totalDana, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>

            </div>


            {{-- PENCARIAN --}}

            <div class="row mb-4">

                <div class="col-md-6">

                    <label class="form-label">
                        Cari Nasabah
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            type="text"
                            id="searchPengajuan"
                            class="form-control"
                            placeholder="Cari nomor atau nama nasabah..."
                        >

                    </div>

                </div>

                <div class="col-md-2 d-flex align-items-end">

                    <button
                        type="button"
                        id="resetFilter"
                        class="btn btn-secondary w-100"
                    >
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </button>

                </div>

            </div>


            {{-- TABEL RIWAYAT --}}

            @if($totalPengajuan > 0)

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Nasabah</th>
                                <th>Nama Nasabah</th>
                                <th>Nominal Pengajuan</th>
                                <th>Tanggal Pencairan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody id="pengajuanTableBody">

                            @foreach($semuaRiwayat as $riwayat)

                                <tr class="pengajuan-row"
                                    data-search="{{ strtolower(($riwayat->no_nasabah ?? '') . ' ' . ($riwayat->nama_nasabah ?? '')) }}">

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $riwayat->no_nasabah ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $riwayat->nama_nasabah ?? '-' }}
                                    </td>

                                    <td>
                                        <strong>
                                            Rp {{ number_format($riwayat->nominal_pengajuan ?? 0, 0, ',', '.') }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $riwayat->tanggal_pencairan
                                            ? \Carbon\Carbon::parse($riwayat->tanggal_pencairan)->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        {{ $riwayat->keterangan ?? '-' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div id="emptySearch" class="alert alert-info mt-3 d-none">
                    <i class="bi bi-info-circle me-2"></i>
                    Data riwayat pengajuan tidak ditemukan.
                </div>

            @else

                <div class="alert alert-info mb-0">

                    <i class="bi bi-info-circle me-2"></i>

                    Belum terdapat riwayat pengajuan dari anggota kelompok ini.

                </div>

            @endif

        </div>

    </div>

</div>


{{-- JAVASCRIPT PENCARIAN --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchPengajuan');
    const resetButton = document.getElementById('resetFilter');
    const rows = document.querySelectorAll('.pengajuan-row');
    const emptySearch = document.getElementById('emptySearch');

    if (!searchInput || !resetButton) {
        return;
    }

    function filterPengajuan() {

        const search = searchInput.value.toLowerCase().trim();

        let jumlahTampil = 0;

        rows.forEach(function (row) {

            const dataSearch = row.dataset.search || '';

            const cocok = dataSearch.includes(search);

            row.style.display = cocok ? '' : 'none';

            if (cocok) {
                jumlahTampil++;
            }

        });

        if (emptySearch) {
            emptySearch.classList.toggle(
                'd-none',
                jumlahTampil > 0
            );
        }

    }

    searchInput.addEventListener('input', filterPengajuan);

    resetButton.addEventListener('click', function () {

        searchInput.value = '';

        filterPengajuan();

    });

});
</script>

@endsection
