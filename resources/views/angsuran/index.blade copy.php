@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold">
                Rencana Angsuran Piutang SPP
            </h3>

            <p class="text-muted mb-0">
                {{ $pencairan->pengajuan->kelompok->nama_kelompok ?? '-' }}
            </p>
        </div>

        <div>
            <button type="button"
                    onclick="window.print()"
                    class="btn btn-primary">
                <i class="bi bi-printer me-1"></i>
                Cetak
            </button>

            <a href="{{ url()->previous() }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))

        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>

    @endif


    {{-- INFORMASI PINJAMAN --}}
    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="row">

                {{-- KIRI --}}
                <div class="col-md-6">

                    <table class="table table-borderless mb-0">

                        <tr>
                            <td width="180">
                                Loan ID
                            </td>

                            <td>
                                :
                                <strong>
                                    {{ $pencairan->pengajuan->kelompok->nama_kelompok ?? '-' }}
                                </strong>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                No. SPK
                            </td>

                            <td>
                                :
                                {{ $pencairan->no_spk ?? '-' }}
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Tanggal Cair
                            </td>

                            <td>
                                :
                                {{ $pencairan->tanggal_pencairan
                                    ? \Carbon\Carbon::parse($pencairan->tanggal_pencairan)->format('d F Y')
                                    : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Alokasi Piutang
                            </td>

                            <td>
                                :
                                <strong>
                                    Rp {{ number_format(
                                        $pencairan->jumlah_pencairan ?? 0,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </strong>
                            </td>
                        </tr>

                    </table>

                </div>


                {{-- KANAN --}}
                <div class="col-md-6">

                    <table class="table table-borderless mb-0">

                        <tr>
                            <td width="180">
                                Jangka Waktu
                            </td>

                            <td>
                                :
                                {{ $angsuran->count() }} Bulan
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Sistem Angsuran
                            </td>

                            <td>
                                :
                                Bulanan {{ $angsuran->count() }} Kali
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Jenis Jasa
                            </td>

                            <td>
                                :
                                Flat
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Prosentase Jasa
                            </td>

                            <td>
                                :
                                1,5% per bulan
                            </td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>


    {{-- TABEL ANGSURAN --}}
    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover text-center align-middle">

                    <thead class="table-light">

                        <tr>
                            <th width="50">Ke</th>
                            <th>Tanggal</th>
                            <th>Pokok</th>
                            <th>Jasa</th>
                            <th>Jumlah</th>
                            <th>Total Target</th>
                            <th>Saldo Pokok</th>
                            <th>Saldo Jasa</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @php
                            $totalPokok = 0;
                            $totalJasa = 0;
                            $totalAngsuran = 0;

                            $saldoPokok = $angsuran->sum('pokok');
                            $saldoJasa = $angsuran->sum('jasa');
                            $totalTarget = 0;
                        @endphp


                        @forelse($angsuran as $item)

                            @php

                                $totalPokok += $item->pokok;
                                $totalJasa += $item->jasa;
                                $totalAngsuran += $item->jumlah_angsuran;

                                $totalTarget += $item->jumlah_angsuran;

                                $saldoPokok -= $item->pokok;
                                $saldoJasa -= $item->jasa;

                            @endphp


                            <tr>

                                {{-- KE --}}
                                <td>
                                    {{ $item->angsuran_ke }}
                                </td>


                                {{-- TANGGAL --}}
                                <td>
                                    {{ $item->tanggal_jatuh_tempo
                                        ? \Carbon\Carbon::parse(
                                            $item->tanggal_jatuh_tempo
                                        )->format('d/m/Y')
                                        : '-' }}
                                </td>


                                {{-- POKOK --}}
                                <td>
                                    Rp
                                    {{ number_format(
                                        $item->pokok,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>


                                {{-- JASA --}}
                                <td>
                                    Rp
                                    {{ number_format(
                                        $item->jasa,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>


                                {{-- JUMLAH --}}
                                <td>
                                    <strong>
                                        Rp
                                        {{ number_format(
                                            $item->jumlah_angsuran,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </strong>
                                </td>


                                {{-- TOTAL TARGET --}}
                                <td>
                                    Rp
                                    {{ number_format(
                                        $totalTarget,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>


                                {{-- SALDO POKOK --}}
                                <td>
                                    Rp
                                    {{ number_format(
                                        max(0, $saldoPokok),
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>


                                {{-- SALDO JASA --}}
                                <td>
                                    Rp
                                    {{ number_format(
                                        max(0, $saldoJasa),
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>


                                {{-- STATUS --}}
                                <td>

                                    @if($item->status == 'Lunas')

                                        <span class="badge bg-success">
                                            Lunas
                                        </span>

                                    @elseif($item->status == 'Terlambat')

                                        <span class="badge bg-danger">
                                            Terlambat
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            Belum Bayar
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9"
                                    class="text-center py-4">

                                    <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>

                                    Belum ada jadwal angsuran.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>


                    {{-- JUMLAH --}}
                    @if($angsuran->count() > 0)

                        <tfoot>

                            <tr class="fw-bold">

                                <td colspan="2">
                                    Jumlah
                                </td>

                                <td>
                                    Rp
                                    {{ number_format(
                                        $totalPokok,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>

                                <td>
                                    Rp
                                    {{ number_format(
                                        $totalJasa,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>

                                <td>
                                    Rp
                                    {{ number_format(
                                        $totalAngsuran,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>

                                <td>
                                    Rp
                                    {{ number_format(
                                        $totalTarget,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>

                                <td>
                                    Rp 0
                                </td>

                                <td>
                                    Rp 0
                                </td>

                                <td>
                                </td>

                            </tr>

                        </tfoot>

                    @endif

                </table>

            </div>

        </div>

    </div>


    {{-- TOMBOL GENERATE --}}
    @if($angsuran->count() == 0)

        <div class="text-center mt-4">

            <form action="{{ route('angsuran.generate', $pencairan->id) }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-calendar-plus me-1"></i>
                    Buat 12 Jadwal Angsuran

                </button>

            </form>

        </div>

    @endif

</div>


{{-- PRINT STYLE --}}
<style>

@media print {

    body * {
        visibility: hidden;
    }

    .container-fluid,
    .container-fluid * {
        visibility: visible;
    }

    .container-fluid {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }

    .btn,
    form {
        display: none !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }

    table {
        font-size: 10px;
    }

    @page {
        size: landscape;
        margin: 10mm;
    }

}

</style>

@endsection