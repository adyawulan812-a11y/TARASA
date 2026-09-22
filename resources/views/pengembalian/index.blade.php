@extends('layouts.app')

@section('title', 'Data Pengembalian')

@section('content')

<div class="page-heading">

    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6">
                <h3>Data Pengembalian</h3>
                <p class="text-subtitle text-muted">
                    Pengelolaan data pembayaran atau pengembalian kredit nasabah.
                </p>
            </div>

            <div class="col-12 col-md-6 text-md-end">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.pengembalian.create') }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i>
                        Tambah Pengembalian
                    </a>
                @endif
            </div>
        </div>
    </div>


    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif


    {{-- Filter --}}
    <section class="section">

        <div class="card">

            <div class="card-body">

                <form method="GET"
                      action="{{ route('admin.pengembalian.index') }}">

                    <div class="row g-3">

                        <div class="col-md-7">

                            <label class="form-label">
                                Pencarian
                            </label>

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   value="{{ request('search') }}"
                                   placeholder="Cari nama, NIK, no nasabah, no pembayaran...">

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

                                @for($tahun = date('Y'); $tahun >= 2020; $tahun--)

                                    <option value="{{ $tahun }}"
                                        {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                        {{ $tahun }}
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


        {{-- Tabel --}}
        <div class="card">

            <div class="card-header">
                <h4 class="card-title">
                    Daftar Pengembalian
                </h4>
            </div>


            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>

                            <tr>
                                <th>No</th>
                                <th>No Pembayaran</th>
                                <th>Nasabah</th>
                                <th>No Pencairan</th>
                                <th>Tanggal</th>
                                <th>Jumlah Bayar</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>


                        <tbody>

                            @forelse($pengembalian as $item)

                                <tr>

                                    <td>
                                        {{ $pengembalian->firstItem() + $loop->index }}
                                    </td>


                                    <td>
                                        <strong>
                                            {{ $item->nomor_pembayaran }}
                                        </strong>
                                    </td>


                                    <td>

                                        @if($item->pencairan?->pengajuan?->nasabah)

                                            {{ $item->pencairan->pengajuan->nasabah->nama }}

                                            <br>

                                            <small class="text-muted">
                                                NIK:
                                                {{ $item->pencairan->pengajuan->nasabah->nik }}
                                            </small>

                                        @else

                                            <span class="text-muted">
                                                -
                                            </span>

                                        @endif

                                    </td>


                                    <td>
                                        {{ $item->pencairan?->nomor_pencairan ?? '-' }}
                                    </td>


                                    <td>
                                        {{ $item->tanggal_pembayaran?->format('d/m/Y') ?? '-' }}
                                    </td>


                                    <td>

                                        <strong>
                                            Rp
                                            {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                        </strong>

                                    </td>


                                    <td>
                                        {{ $item->keterangan ?? '-' }}
                                    </td>


                                    <td>

                                        <div class="d-flex gap-1">

                                            <a href="{{ route('admin.pengembalian.show', $item->id) }}"
                                               class="btn btn-sm btn-info"
                                               title="Detail">

                                                <i class="bi bi-eye"></i>

                                            </a>


                                            @if(auth()->user()->role === 'admin')

                                                <a href="{{ route('admin.pengembalian.edit', $item->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="Edit">

                                                    <i class="bi bi-pencil"></i>

                                                </a>


                                                <form action="{{ route('admin.pengembalian.destroy', $item->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-danger"
                                                            title="Hapus">

                                                        <i class="bi bi-trash"></i>

                                                    </button>

                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8"
                                        class="text-center py-4">

                                        <i class="bi bi-inbox fs-1 text-muted"></i>

                                        <p class="mt-2 mb-0">
                                            Belum ada data pengembalian.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <div class="mt-3">

                    {{ $pengembalian->links() }}

                </div>

            </div>

        </div>

    </section>

</div>

@endsection