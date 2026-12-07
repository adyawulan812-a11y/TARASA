@extends('layouts.app')

@section('title', 'Dashboard TARASA')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    /* ===== Palet & font (hanya tampilan) ===== */
    .dashboard-welcome,
    .page-content {
        --tz-ink: #1a2c42;
        --tz-teal: #1A5FB8;
        --tz-teal-2: #1A5FB8;
        --tz-amber: #f2a93b;
        --tz-amber-dk: #b9710a;
        --tz-blue: #4a6fa5;
        --tz-mist: #f2f5fa;
        --tz-line: #e2e8f0;
        --tz-muted: #5f6f82;

        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }

    /* ===== Banner sambutan ===== */
    .page-heading:has(> .dashboard-welcome) {
        margin-bottom: 0;
    }

    .dashboard-welcome {
        position: relative;
        overflow: hidden;
        margin-bottom: 0;
        padding: 34px 36px 92px;
        background: var(--tz-teal);
        border-radius: 20px;
    }

    /* motif lingkaran bertumpuk = kelompok */
    .dashboard-welcome::before,
    .dashboard-welcome::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .dashboard-welcome::before {
        width: 300px;
        height: 300px;
        right: -60px;
        top: -110px;
        border: 1.5px solid rgba(255, 255, 255, .17);
        box-shadow:
            -120px 110px 0 -30px rgba(255, 255, 255, .06),
            -70px 190px 0 -60px transparent;
    }

    .dashboard-welcome::after {
        width: 170px;
        height: 170px;
        right: 150px;
        bottom: -90px;
        border: 1.5px solid rgba(255, 255, 255, .17);
        background: rgba(255, 255, 255, .05);
    }

    .dashboard-welcome h3 {
        position: relative;
        z-index: 1;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.2;
        color: #fff;
        margin-bottom: 10px;
        overflow-wrap: anywhere;
    }

    .dashboard-welcome p {
        position: relative;
        z-index: 1;
        display: inline-block;
        padding: 6px 14px;
        border-radius: 999px;
        background: var(--tz-amber);
        font-size: 13px;
        font-weight: 700;
        color: #4a2f00;
        margin-bottom: 0;
    }

    /* ===== Kartu statistik (menumpuk di bawah banner) ===== */
    .page-content > .row:first-child {
        position: relative;
        z-index: 2;
        margin-top: -58px;
        padding: 0 16px;
    }

    .dashboard-stat {
        border: 1px solid var(--tz-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 10px 26px rgba(26, 95, 184, 0.10);
        height: 100%;
        transition: box-shadow 0.2s ease;
    }

    .dashboard-stat:hover {
        box-shadow: 0 14px 32px rgba(26, 95, 184, 0.16);
    }

    .dashboard-stat .card-body {
        padding: 22px 24px;
    }

    .stat-label {
        color: var(--tz-muted);
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .stat-number {
        color: var(--tz-ink);
        font-size: 32px;
        font-weight: 800;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
        margin-bottom: 0;
    }

    .dashboard-stat small {
        color: var(--tz-muted) !important;
        font-size: 12px;
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        font-size: 25px;
        flex-shrink: 0;
    }

    .icon-blue {
        background: #e3edfa;
        color: var(--tz-teal);
    }

    .icon-purple {
        background: #fdeccc;
        color: var(--tz-amber-dk);
    }

    .icon-green {
        background: #e2ebf7;
        color: var(--tz-blue);
    }

    /* ===== Kartu grafik ===== */
    .dashboard-card {
        border: 1px solid var(--tz-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 10px rgba(26, 95, 184, 0.05);
        height: 100%;
        overflow: hidden;
    }

    .dashboard-card .card-header {
        background: #fff;
        border-bottom: 1px solid var(--tz-line);
        padding: 22px 26px;
    }

    .dashboard-card .card-header h5 {
        color: var(--tz-ink);
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .dashboard-card .card-header p {
        color: var(--tz-muted);
        font-size: 13px;
        margin-bottom: 0;
    }

    .dashboard-card .card-body {
        padding: 26px;
    }

    /* ===== Komponen lain (belum dipakai, disamakan gayanya) ===== */
    .group-highlight {
        text-align: center;
        padding: 18px 8px;
    }

    .group-trophy {
        width: 68px;
        height: 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #fdeccc;
        color: var(--tz-amber-dk);
        font-size: 30px;
    }

    .group-name {
        color: var(--tz-ink);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 10px;
        overflow-wrap: anywhere;
    }

    .group-count {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 20px;
        background: #e3edfa;
        color: var(--tz-teal);
        font-size: 12px;
        font-weight: 600;
    }

    .empty-state {
        text-align: center;
        color: var(--tz-muted);
        padding: 30px 10px;
    }

    .empty-state i {
        display: block;
        font-size: 36px;
        margin-bottom: 12px;
        color: #b9c6d8;
    }

    .dashboard-table {
        margin-bottom: 0;
    }

    .dashboard-table thead th {
        background: var(--tz-mist);
        color: var(--tz-muted);
        font-size: 12px;
        font-weight: 700;
        padding: 14px 16px;
        border-bottom: 1px solid var(--tz-line);
        white-space: nowrap;
    }

    .dashboard-table tbody td {
        color: #3f4f63;
        font-size: 13px;
        padding: 15px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #edf1f7;
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: none;
    }

    .dashboard-table tbody tr:hover {
        background: #f8fafd;
    }

    .customer-name {
        color: var(--tz-ink);
        font-weight: 600;
    }

    .customer-number {
        display: inline-flex;
        width: 27px;
        height: 27px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: var(--tz-mist);
        color: var(--tz-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-active {
        background: #e3edfa;
        color: var(--tz-teal);
    }

    .status-inactive {
        background: #eef1f5;
        color: #6b7a8d;
    }

    /* ===== Responsif ===== */
    @media (max-width: 991px) {
        .dashboard-welcome {
            padding: 28px 24px 86px;
        }

        .page-content > .row:first-child {
            padding: 0 10px;
        }
    }

    @media (max-width: 767px) {
        .dashboard-welcome h3 {
            font-size: 23px;
        }

        .dashboard-welcome::before {
            opacity: .5;
        }

        .page-content > .row:first-child {
            margin-top: -50px;
            padding: 0 6px;
        }

        .dashboard-stat .card-body {
            padding: 18px;
        }

        .stat-number {
            font-size: 26px;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            font-size: 21px;
        }

        .dashboard-card .card-header,
        .dashboard-card .card-body {
            padding: 16px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard-stat {
            transition: none;
        }
    }
</style>

<div class="page-heading">
    <div class="dashboard-welcome">
        <h3>Selamat Datang, {{ Auth::user()->name }} 👋</h3>

        <p>
            @if(Auth::user()->role === 'admin')
                Selamat datang Admin di Dashboard TARASA.
            @elseif(Auth::user()->role === 'karyawan')
                Selamat datang Karyawan di Dashboard TARASA.
            @else
                Selamat datang di Dashboard TARASA.
            @endif
        </p>
    </div>
</div>

<div class="page-content">

    {{-- STATISTIK UTAMA --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL NASABAH --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label">Total Nasabah</p>
                            <h3 class="stat-number">{{ $totalNasabah }}</h3>
                        </div>

                        <div class="stat-icon icon-blue">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL KELOMPOK --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label">Total Kelompok</p>
                            <h3 class="stat-number">{{ $totalKelompok }}</h3>
                        </div>

                        <div class="stat-icon icon-purple">
                            <i class="bi bi-diagram-3-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RATA-RATA ANGGOTA --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card dashboard-stat">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label">Rata-rata Anggota</p>
                            <h3 class="stat-number">{{ $rataRataAnggota }}</h3>
                            <small class="text-muted">Anggota per kelompok</small>
                        </div>

                        <div class="stat-icon icon-green">
                            <i class="bi bi-bar-chart-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- INFORMASI KELOMPOK DAN NASABAH TERBARU --}}
   
{{-- GRAFIK JUMLAH NASABAH PER KELOMPOK --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card dashboard-card">

            <div class="card-header">
                <h5>Jumlah Nasabah per Kelompok</h5>
                <p>Distribusi jumlah nasabah berdasarkan kelompok</p>
            </div>

            <div class="card-body">
                <div style="position: relative; height: 350px;">
                    <canvas id="grafikKelompok"></canvas>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- INFORMASI KELOMPOK DAN NASABAH TERBARU --}}
<div class="row g-3">

</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('grafikKelompok');

    if (!canvas) {
        console.error('Canvas grafik kelompok tidak ditemukan.');
        return;
    }

    const namaKelompok = @json($namaKelompok);
    const jumlahNasabah = @json($jumlahNasabahKelompok);

    if (typeof Chart === 'undefined') {
        console.error('Chart.js gagal dimuat.');
        return;
    }

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: namaKelompok,

            datasets: [{
                label: 'Jumlah Nasabah',
                data: jumlahNasabah,
                backgroundColor: '#1A5FB8',
                hoverBackgroundColor: '#124a94',
                borderRadius: 8,
                borderSkipped: false,
                maxBarThickness: 45
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#5f6f82',
                        font: { family: "'Plus Jakarta Sans', sans-serif" }
                    }
                },

                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: '#5f6f82',
                        font: { family: "'Plus Jakarta Sans', sans-serif" }
                    },
                    grid: {
                        color: '#e6ecf4'
                    }
                }
            },

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    backgroundColor: '#1a2c42',
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: {
                        label: function (context) {
                            return 'Jumlah nasabah: ' + context.parsed.y;
                        }
                    }
                }
            }
        }
    });

});
</script>

@endsection
