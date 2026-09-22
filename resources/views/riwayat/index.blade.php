@extends('layouts.app')

@section('title', 'Riwayat Tahunan')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-6">

                <h3>Riwayat Tahunan</h3>

                <p class="text-subtitle text-muted">
                    Melihat riwayat pengajuan, pencairan, dan pengembalian nasabah berdasarkan tahun.
                </p>

            </div>

        </div>

    </div>


    <section class="section">

        {{-- FILTER --}}

        <div class="card">

            <div class="card-body">

                <form method="GET"
                      action="{{ route('admin.riwayat.index') }}">

                    <div class="row g-3">

                        <div class="col-md-7">

                            <label class="form-label">
                                Cari Nasabah
                            </label>

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   value="{{ request('search') }}"
                                   placeholder="Nama, NIK, atau No. Nasabah">

                        </div>


                        <div class="col-md-3">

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
                                        {{ request('tahun') == $i ? 'selected' : '' }}>

                                        {{ $i }}

                                    </option>

                                @endfor

                            </select>

                        </div>


                        <div class="col-md-2 d-flex align-items-end">

                            <button type="submit"
                                    class="btn btn-primary w-100">

                                <i class="bi bi-search"></i>

                                Cari

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- TABEL --}}

        <div class="card">

    <div class="card-header">

        <h4 class="card-title">
            Riwayat Nasabah
        </h4>

    </div>


    <div class="card-body">

        <div class="table-responsive">

            <table id="tableRiwayat" class="table table-hover">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>No. Nasabah</th>

                        <th>Nama</th>

                        <th>NIK</th>

                        <th>Jumlah Pengajuan</th>

                        <th>Jumlah Pencairan</th>

                        <th>Total Pengembalian</th>

                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($nasabah as $item)

                        @php

                            $totalPengajuan = $item->pengajuan->sum('jumlah_pengajuan');

                            $totalPencairan = $item->pengajuan
                                ->sum(function ($pengajuan) {
                                    return $pengajuan->pencairan?->jumlah_pencairan ?? 0;
                                });

                            $totalPengembalian = $item->pengajuan
                                ->sum(function ($pengajuan) {

                                    if (!$pengajuan->pencairan) {
                                        return 0;
                                    }

                                    return $pengajuan->pencairan
                                        ->pengembalian
                                        ->sum('jumlah_bayar');

                                });

                        @endphp


                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>


                            <td>

                                <strong>
                                    {{ $item->no_nasabah }}
                                </strong>

                            </td>


                            <td>
                                {{ $item->nama }}
                            </td>


                            <td>
                                {{ $item->nik }}
                            </td>


                            <td>

                                Rp
                                {{ number_format($totalPengajuan, 0, ',', '.') }}

                            </td>


                            <td>

                                Rp
                                {{ number_format($totalPencairan, 0, ',', '.') }}

                            </td>


                            <td>

                                Rp
                                {{ number_format($totalPengembalian, 0, ',', '.') }}

                            </td>


                            <td>

                                <a href="{{ route('admin.riwayat.show', [
                                    'nasabah' => $item->id,
                                    'tahun' => request('tahun')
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

                                <i class="bi bi-inbox fs-1 text-muted"></i>

                                <p class="mt-2 mb-0">

                                    Tidak ada riwayat nasabah

                                    @if(request('tahun'))
                                        pada tahun {{ request('tahun') }}
                                    @endif

                                </p>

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