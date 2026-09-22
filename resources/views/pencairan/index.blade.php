@extends('layouts.app')

@section('title', 'Data Pencairan')

@section('content')

<div class="page-heading">

    <div class="page-title">
        <div class="row">

            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data Pencairan</h3>
                <p class="text-subtitle text-muted">
                    Kelola data pencairan dana nasabah TARASA
                </p>
            </div>

            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb"
                     class="breadcrumb-header float-start float-lg-end">

                    <ol class="breadcrumb">

                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            Pencairan
                        </li>

                    </ol>

                </nav>
            </div>

        </div>
    </div>


    <section class="section">

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                <i class="bi bi-check-circle me-2"></i>

                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>

        @endif


        <div class="card">

            <div class="card-header">

                <div class="d-flex justify-content-between align-items-center">

                    <h4 class="card-title mb-0">
                        <i class="bi bi-cash-stack me-2"></i>
                        Daftar Pencairan
                    </h4>

                    @if(Auth::user()->role === 'admin')

                        <a href="{{ route('admin.pencairan.create') }}"
                           class="btn btn-primary">

                            <i class="bi bi-plus-circle me-1"></i>
                            Tambah Pencairan

                        </a>

                    @endif

                </div>

            </div>


            <div class="card-body">

                {{-- FILTER --}}
                <form action="{{ route('admin.pencairan.index') }}"
                      method="GET"
                      class="mb-4">

                    <div class="row g-2">

                        <div class="col-md-5">

                            <label class="form-label">
                                Cari Nasabah
                            </label>

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Nama / NIK / No. Nasabah / No. Pencairan"
                                   value="{{ request('search') }}">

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

                                <i class="bi bi-search me-1"></i>
                                Cari

                            </button>

                        </div>


                        <div class="col-md-2 d-flex align-items-end">

                            <a href="{{ route('admin.pencairan.index') }}"
                               class="btn btn-secondary w-100">

                                <i class="bi bi-arrow-clockwise me-1"></i>
                                Reset

                            </a>

                        </div>

                    </div>

                </form>

                {{-- TABLE --}}
                <div class="table-responsive">

                    <table id="tablePencairan" class="table table-striped table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Pencairan</th>
                                <th>Nasabah</th>
                                <th>No. Pengajuan</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($pencairan as $item)

                                <tr>

                                    {{-- NO --}}
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- NO. PENCAIRAN --}}
                                    <td>
                                        <strong>
                                            {{ $item->nomor_pencairan }}
                                        </strong>
                                    </td>

                                    {{-- NASABAH --}}
                                    <td>
                                        <strong>
                                            {{ $item->pengajuan->nasabah->nama }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            {{ $item->pengajuan->nasabah->no_nasabah }}
                                        </small>
                                    </td>

                                    {{-- NO. PENGAJUAN --}}
                                    <td>
                                        {{ $item->pengajuan->nomor_pengajuan }}
                                    </td>

                                    {{-- TANGGAL --}}
                                    <td>
                                        {{ $item->tanggal_pencairan->format('d-m-Y') }}
                                    </td>

                                    {{-- JUMLAH --}}
                                    <td>
                                        <strong>
                                            Rp {{ number_format($item->jumlah_pencairan, 0, ',', '.') }}
                                        </strong>
                                    </td>

                                    {{-- METODE --}}
                                    <td>
                                        {{ $item->metode ?? '-' }}
                                    </td>

                                    {{-- AKSI --}}
                                    <td>

                                        <div class="d-flex gap-1">

                                            {{-- DETAIL --}}
                                            <a
                                                href="{{ route('admin.pencairan.show', $item->id) }}"
                                                class="btn btn-sm btn-info"
                                                title="Detail"
                                            >
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            @if(Auth::user()->role === 'admin')

                                                {{-- EDIT --}}
                                                <a
                                                    href="{{ route('admin.pencairan.edit', $item->id) }}"
                                                    class="btn btn-sm btn-warning"
                                                    title="Edit"
                                                >
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                {{-- HAPUS --}}
                                                <form
                                                    action="{{ route('admin.pencairan.destroy', $item->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data pencairan ini?')"
                                                >

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Hapus"
                                                    >
                                                        <i class="bi bi-trash"></i>
                                                    </button>

                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8" class="text-center py-4">

                                        <i class="bi bi-inbox fs-1 text-muted"></i>

                                        <p class="text-muted mb-0">
                                            Belum ada data pencairan.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- <div class="mt-3">

                    {{ $pencairan->withQueryString()->links() }}

                </div> --}}

            </div>

        </div>

    </section>

</div>

@endsection