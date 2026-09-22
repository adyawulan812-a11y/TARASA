@extends('layouts.app')

@section('title', 'Dashboard TARASA')

@section('content')

<div class="page-heading">

    <h3>Dashboard TARASA</h3>

    <p class="text-subtitle text-muted">
        Tarub Akses Nasabah
    </p>

</div>

<div class="page-content">

    {{-- ===================== STATISTIK ===================== --}}
    <div class="row">

        {{-- TOTAL NASABAH --}}
        <div class="col-12 col-md-6 col-lg-4">

            <div class="card">
                <div class="card-body">

                    <div class="row align-items-center">

                        <div class="col-8">

                            <h6 class="text-muted">
                                Total Nasabah
                            </h6>

                            <h3 class="mb-0">
                                {{ $totalNasabah }}
                            </h3>

                        </div>

                        <div class="col-4 text-end">

                            <i class="bi bi-people-fill fs-1"></i>

                        </div>

                    </div>

                </div>
            </div>

        </div>


        {{-- NASABAH AKTIF --}}
        <div class="col-12 col-md-6 col-lg-4">

            <div class="card">
                <div class="card-body">

                    <div class="row align-items-center">

                        <div class="col-8">

                            <h6 class="text-muted">
                                Nasabah Aktif
                            </h6>

                            <h3 class="mb-0">
                                {{ $nasabahAktif }}
                            </h3>

                        </div>

                        <div class="col-4 text-end">

                            <i class="bi bi-person-check-fill fs-1"></i>

                        </div>

                    </div>

                </div>
            </div>

        </div>


        {{-- TOTAL PENGAJUAN --}}
        <div class="col-12 col-md-6 col-lg-4">

            <div class="card">
                <div class="card-body">

                    <div class="row align-items-center">

                        <div class="col-8">

                            <h6 class="text-muted">
                                Total Pengajuan
                            </h6>

                            <h3 class="mb-0">
                                {{ $totalPengajuan }}
                            </h3>

                        </div>

                        <div class="col-4 text-end">

                            <i class="bi bi-file-earmark-text-fill fs-1"></i>

                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>


    {{-- ===================== GRAFIK ===================== --}}
    <div class="row">

        {{-- GRAFIK PENGAJUAN PER BULAN --}}
        <div class="col-12 col-lg-8">

            <div class="card">

                <div class="card-header">

                    <h4 class="card-title mb-0">
                        Pengajuan Per Bulan
                    </h4>

                    <small class="text-muted">
                        Jumlah pengajuan berdasarkan bulan
                    </small>

                </div>

                <div class="card-body">

                    <canvas id="grafikPengajuan"></canvas>

                </div>

            </div>

        </div>


        {{-- GRAFIK STATUS --}}
        <div class="col-12 col-lg-4">

            <div class="card">

                <div class="card-header">

                    <h4 class="card-title mb-0">
                        Status Pengajuan
                    </h4>

                    <small class="text-muted">
                        Distribusi status pengajuan
                    </small>

                </div>

                <div class="card-body">

                    <canvas id="grafikStatus"></canvas>

                </div>

            </div>

        </div>

    </div>


    {{-- ===================== PENGAJUAN TERBARU ===================== --}}
    <div class="card">

        <div class="card-header">

            <h4 class="card-title mb-0">
                Pengajuan Terbaru
            </h4>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped">

                    <thead>

                        <tr>

                            <th>No</th>
                            <th>Nomor</th>
                            <th>Nasabah</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pengajuanTerbaru as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->nomor_pengajuan }}
                                </td>

                                <td>
                                    {{ $item->nasabah->nama ?? '-' }}
                                </td>

                                <td>

                                    {{ $item->tanggal_pengajuan
                                        ? $item->tanggal_pengajuan->format('d-m-Y')
                                        : '-' }}

                                </td>

                                <td>

                                    Rp {{ number_format(
                                        $item->jumlah_pengajuan,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>

                                <td>

                                    @php

                                        $badge = match($item->status) {

                                            'Diajukan'  => 'bg-warning',
                                            'Diproses'  => 'bg-info',
                                            'Disetujui' => 'bg-success',
                                            'Ditolak'   => 'bg-danger',
                                            'Dicairkan' => 'bg-primary',

                                            default => 'bg-secondary'

                                        };

                                    @endphp

                                    <span class="badge {{ $badge }}">
                                        {{ $item->status }}
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center">

                                    Belum ada data pengajuan.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


{{-- ===================== CHART.JS ===================== --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    /* ===============================
       GRAFIK PENGAJUAN PER BULAN
    =============================== */

    const ctxPengajuan =
        document.getElementById('grafikPengajuan');

    new Chart(ctxPengajuan, {

        type: 'line',

        data: {

            labels: @json($bulanPengajuan),

            datasets: [{

                label: 'Jumlah Pengajuan',

                data: @json($jumlahPengajuanBulan),

                borderWidth: 2,

                tension: 0.3,

                fill: false,

                pointRadius: 4

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        precision: 0

                    }

                }

            },

            plugins: {

                legend: {

                    display: true

                }

            }

        }

    });


    /* ===============================
       GRAFIK STATUS PENGAJUAN
    =============================== */

    const ctxStatus =
        document.getElementById('grafikStatus');

    new Chart(ctxStatus, {

        type: 'doughnut',

        data: {

            labels: @json($statusPengajuan->keys()),

            datasets: [{

                data: @json($statusPengajuan->values()),

                borderWidth: 1

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {

                    position: 'bottom'

                }

            }

        }

    });

});

</script>


<style>

#grafikPengajuan {
    min-height: 300px;
}

#grafikStatus {
    min-height: 300px;
}

</style>

@endsection