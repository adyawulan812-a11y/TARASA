@extends('layouts.app')

@section('title', 'Laporan')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-7">

                <h3>Laporan</h3>

                <p class="text-subtitle text-muted">
                    Rekap data pengelolaan nasabah dan kredit Bumdesma Tarub LKD.
                </p>

            </div>

        </div>

    </div>


    <section class="section">


        {{-- FILTER --}}

        <div class="card">

            <div class="card-body">

                <form method="GET"
                      action="{{ route('admin.laporan.index') }}">

                    <div class="row g-3">

                        <div class="col-md-4">

                            <label class="form-label">
                                Tahun
                            </label>

                            <select name="tahun"
                                    class="form-select">

                                <option value="">
                                    Semua Tahun
                                </option>

                                @for($i = date('Y'); $i >= 2020; $i--)

                                    <option value="{{ $i }}"
                                        {{ $tahun == $i ? 'selected' : '' }}>

                                        {{ $i }}

                                    </option>

                                @endfor

                            </select>

                        </div>


                        <div class="col-md-2 d-flex align-items-end">

                            <button type="submit"
                                    class="btn btn-primary w-100">

                                <i class="bi bi-search"></i>
                                Tampilkan

                            </button>

                        </div>


                        <div class="col-md-2 d-flex align-items-end">

                            <a href="{{ route('admin.laporan.print', [
                                'tahun' => $tahun
                            ]) }}"
                               target="_blank"
                               class="btn btn-secondary w-100">

                                <i class="bi bi-printer"></i>
                                Cetak

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- JUDUL LAPORAN --}}

        <div class="card">

            <div class="card-body">

                <div class="text-center mb-4">

                    <h4>
                        LAPORAN PENGELOLAAN NASABAH
                    </h4>

                    <h5>
                        BUMDESMA TARUB LKD
                    </h5>

                    <p class="text-muted mb-0">

                        @if($tahun)
                            Tahun {{ $tahun }}
                        @else
                            Seluruh Tahun
                        @endif

                    </p>

                </div>


                {{-- RINGKASAN --}}

                <div class="row">


                    <div class="col-md-3">

                        <div class="card bg-light">

                            <div class="card-body">

                                <h6 class="text-muted">
                                    Total Nasabah
                                </h6>

                                <h4>
                                    {{ $totalNasabah }}
                                </h4>

                            </div>

                        </div>

                    </div>


                    <div class="col-md-3">

                        <div class="card bg-light">

                            <div class="card-body">

                                <h6 class="text-muted">
                                    Total Pengajuan
                                </h6>

                                <h4>
                                    Rp {{ number_format($totalPengajuan, 0, ',', '.') }}
                                </h4>

                            </div>

                        </div>

                    </div>


                    <div class="col-md-3">

                        <div class="card bg-light">

                            <div class="card-body">

                                <h6 class="text-muted">
                                    Total Pencairan
                                </h6>

                                <h4>
                                    Rp {{ number_format($totalPencairan, 0, ',', '.') }}
                                </h4>

                            </div>

                        </div>

                    </div>


                    <div class="col-md-3">

                        <div class="card bg-light">

                            <div class="card-body">

                                <h6 class="text-muted">
                                    Total Pengembalian
                                </h6>

                                <h4>
                                    Rp {{ number_format($totalPengembalian, 0, ',', '.') }}
                                </h4>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- SISA --}}

                <div class="alert alert-info">

                    <strong>
                        Total Sisa Pengembalian:
                    </strong>

                    Rp {{ number_format($totalSisa, 0, ',', '.') }}

                </div>


                {{-- TABEL --}}

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>No. Nasabah</th>

                                <th>Nama</th>

                                <th>Pengajuan</th>

                                <th>Pencairan</th>

                                <th>Pengembalian</th>

                                <th>Sisa</th>

                                <th>Aksi</th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($nasabah as $item)

                                @php

                                    $pengajuan = $item->pengajuan;

                                    $jumlahPengajuan = $pengajuan
                                        ->sum('jumlah_pengajuan');

                                    $jumlahPencairan = $pengajuan
                                        ->sum(function ($data) {
                                            return $data->pencairan?->jumlah_pencairan ?? 0;
                                        });

                                    $jumlahPengembalian = $pengajuan
                                        ->sum(function ($data) {

                                            if (!$data->pencairan) {
                                                return 0;
                                            }

                                            return $data->pencairan
                                                ->pengembalian
                                                ->sum('jumlah_bayar');

                                        });

                                    $sisa = $jumlahPencairan - $jumlahPengembalian;

                                @endphp


                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $item->no_nasabah }}
                                    </td>

                                    <td>
                                        {{ $item->nama }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($jumlahPengajuan, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($jumlahPencairan, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($jumlahPengembalian, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($sisa, 0, ',', '.') }}
                                    </td>

                                    <td>

                                        <a href="{{ route('admin.laporan.show', [
                                            'nasabah' => $item->id,
                                            'tahun' => $tahun
                                        ]) }}"
                                           class="btn btn-sm btn-info">

                                            <i class="bi bi-eye"></i>
                                            Detail

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8"
                                        class="text-center py-4">

                                        Belum ada data laporan.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection