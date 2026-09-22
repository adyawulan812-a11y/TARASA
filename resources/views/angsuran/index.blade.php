@extends('layouts.app')

@section('title', 'Data Angsuran')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="mb-1">
                Data Angsuran
            </h4>

            <p class="text-muted mb-0">
                Jadwal pembayaran angsuran nasabah
            </p>
        </div>

        <a href="{{ route('admin.pencairan.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

    </div>


    {{-- INFORMASI PENCAIRAN --}}
    <div class="card mb-4">

        <div class="card-header">
            <h5 class="mb-0">
                Informasi Pencairan
            </h5>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-3">
                    <small class="text-muted">
                        Nomor Pencairan
                    </small>

                    <h6>
                        {{ $pencairan->nomor_pencairan }}
                    </h6>
                </div>


                <div class="col-md-3">
                    <small class="text-muted">
                        Nasabah
                    </small>

                    <h6>
                        {{ $pencairan->nasabah }}
                    </h6>
                </div>


                <div class="col-md-3">
                    <small class="text-muted">
                        Tanggal Pencairan
                    </small>

                    <h6>
                        {{ $pencairan->tanggal_pencairan
                            ? $pencairan->tanggal_pencairan->format('d-m-Y')
                            : '-' }}
                    </h6>
                </div>


                <div class="col-md-3">
                    <small class="text-muted">
                        Jumlah Pencairan
                    </small>

                    <h6>
                        Rp
                        {{ number_format(
                            $pencairan->jumlah_pencairan,
                            0,
                            ',',
                            '.'
                        ) }}
                    </h6>
                </div>

            </div>

        </div>

    </div>


    {{-- ALERT SUCCESS --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="bi bi-check-circle me-1"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- TOMBOL GENERATE --}}
    <div class="card mb-4">

        <div class="card-body">

            <form action="{{ route(
                'admin.angsuran.generate',
                $pencairan->id
            ) }}"
            method="POST">

                @csrf

                <button type="submit"
                        class="btn btn-primary"
                        onclick="return confirm(
                            'Generate ulang 12 jadwal angsuran?'
                        )">

                    <i class="bi bi-calendar-plus me-1"></i>

                    Generate Jadwal Angsuran
                </button>

            </form>

        </div>

    </div>


    {{-- TABEL ANGSURAN --}}
    <div class="card">

        <div class="card-header">

            <h5 class="mb-0">
                Jadwal Angsuran
            </h5>

        </div>

        <div class="card-body">

            @if($angsuran->count() > 0)

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>

                            <tr>

                                <th width="60">
                                    No
                                </th>

                                <th>
                                    Angsuran Ke
                                </th>

                                <th>
                                    Jatuh Tempo
                                </th>

                                <th>
                                    Pokok
                                </th>

                                <th>
                                    Jasa
                                </th>

                                <th>
                                    Jumlah Angsuran
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Tanggal Bayar
                                </th>

                                <th width="100">
                                    Aksi
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($angsuran as $item)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        Angsuran
                                        {{ $item->angsuran_ke }}
                                    </td>

                                    <td>
                                        {{ $item->tanggal_jatuh_tempo
                                            ? $item->tanggal_jatuh_tempo->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        Rp
                                        {{ number_format(
                                            $item->pokok,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>

                                    <td>
                                        Rp
                                        {{ number_format(
                                            $item->jasa,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>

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

                        {{-- STATUS --}}
                        <td>
                            @if($item->status == 'Lunas')
                                <span class="badge bg-success">
                                    Lunas
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    Belum Bayar
                                </span>
                            @endif
                        </td>

                        {{-- TANGGAL BAYAR --}}
                        <td>
                            {{ $item->tanggal_bayar
                                ? $item->tanggal_bayar->format('d-m-Y')
                                : '-' }}
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <div class="d-flex gap-1">

                                {{-- EDIT --}}
                                <a href="{{ route('admin.angsuran.edit', $item->id) }}"
                                class="btn btn-sm btn-warning"
                                title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- BAYAR --}}
                                @if($item->status != 'Lunas')

                                    <form action="{{ route('admin.angsuran.bayar', $item->id) }}"
                                        method="POST"
                                        class="d-inline">
                                        @csrf

                                        <input type="hidden"
                                            name="tanggal_bayar"
                                            value="{{ date('Y-m-d') }}">

                                        <button type="submit"
                                                class="btn btn-sm btn-success"
                                                title="Tandai Lunas"
                                                onclick="return confirm('Tandai angsuran ini sebagai lunas?')">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>

                                @else

                                    <span class="btn btn-sm btn-success disabled"
                                        title="Sudah Lunas">
                                        <i class="bi bi-check-circle-fill"></i>
                                    </span>

                                @endif

                            </div>
                        </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center py-5">

                    <i class="bi bi-calendar-x"
                       style="font-size: 50px;">
                    </i>

                    <h5 class="mt-3">
                        Belum Ada Jadwal Angsuran
                    </h5>

                    <p class="text-muted">
                        Klik tombol Generate Jadwal Angsuran
                        untuk membuat jadwal pembayaran.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection