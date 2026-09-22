@extends('layouts.app')

@section('title', 'Data Pengajuan')

@section('content')

<div class="page-heading">

    <div class="d-flex justify-content-between align-items-center">

        <div>
            <h3>Data Pengajuan</h3>

            <p class="text-muted">
                Data pengajuan nasabah BUMDesma Tarub LKD
            </p>
        </div>

        @if(Auth::user()->role === 'admin')

        <div class="d-flex align-items-center gap-2 flex-wrap">

            {{-- IMPORT EXCEL --}}
            <button type="button"
                    class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#modalImportPengajuan">

                <i class="bi bi-file-earmark-excel me-1"></i>
                Import Excel

            </button>

            {{-- TAMBAH PENGAJUAN --}}
            <a href="{{ route('admin.pengajuan.create') }}"
               class="btn btn-primary">

                <i class="bi bi-plus-circle me-1"></i>
                Tambah Pengajuan

            </a>

        </div>

        @endif

    </div>

</div>


<div class="page-content">

    {{-- ================================
         FILTER
    ================================= --}}

    <div class="card">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.pengajuan.index') }}">

                <div class="row">

                    {{-- SEARCH --}}
                    <div class="col-md-4 mb-3">

                        <label>
                            Cari Nasabah
                        </label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Nama / NIK / No Nasabah"
                            value="{{ request('search') }}">

                    </div>


                    {{-- TAHUN --}}
                    <div class="col-md-3 mb-3">

                        <label>
                            Tahun
                        </label>

                        <select name="tahun"
                                class="form-select">

                            <option value="">
                                Semua Tahun
                            </option>

                            @foreach($tahunPengajuan as $tahun)

                                <option value="{{ $tahun }}"
                                    {{ request('tahun') == $tahun ? 'selected' : '' }}>

                                    {{ $tahun }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- STATUS --}}
                    <div class="col-md-3 mb-3">

                        <label>
                            Status
                        </label>

                        <select name="status"
                                class="form-select">

                            <option value="">
                                Semua Status
                            </option>

                            <option value="Diajukan"
                                {{ request('status') == 'Diajukan' ? 'selected' : '' }}>
                                Diajukan
                            </option>

                            <option value="Diproses"
                                {{ request('status') == 'Diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>

                            <option value="Disetujui"
                                {{ request('status') == 'Disetujui' ? 'selected' : '' }}>
                                Disetujui
                            </option>

                            <option value="Ditolak"
                                {{ request('status') == 'Ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>

                            <option value="Dicairkan"
                                {{ request('status') == 'Dicairkan' ? 'selected' : '' }}>
                                Dicairkan
                            </option>

                        </select>

                    </div>


                    {{-- CARI --}}
                    <div class="col-md-2 mb-3 d-flex align-items-end">

                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>
                            Cari

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- ================================
         DAFTAR PENGAJUAN
    ================================= --}}

    <div class="card">

        <div class="card-header">

            <h4>
                Daftar Pengajuan
            </h4>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table id="tablePengajuan"
                       class="table table-striped">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>No. Pengajuan</th>

                            <th>Nasabah</th>

                            <th>Tanggal</th>

                            <th>Jumlah</th>

                            <th>Tujuan</th>

                            <th>Status</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>

                    @forelse($pengajuan as $item)

                        <tr>

                            {{-- NO --}}
                            <td>
                                {{ $pengajuan->firstItem() + $loop->index }}
                            </td>


                            {{-- NO PENGAJUAN --}}
                            <td>

                                <strong>
                                    {{ $item->nomor_pengajuan }}
                                </strong>

                            </td>


                            {{-- NASABAH --}}
                            <td>

                                <strong>
                                    {{ $item->nasabah->nama }}
                                </strong>

                                <br>

                                <small class="text-muted">
                                    {{ $item->nasabah->no_nasabah }}
                                </small>

                            </td>


                            {{-- TANGGAL --}}
                            <td>

                                {{ $item->tanggal_pengajuan->format('d-m-Y') }}

                            </td>


                            {{-- JUMLAH --}}
                            <td>

                                Rp {{ number_format(
                                    $item->jumlah_pengajuan,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </td>


                            {{-- TUJUAN --}}
                            <td>

                                {{ $item->tujuan ?? '-' }}

                            </td>


                            {{-- STATUS --}}
                            <td>

                                @if($item->status == 'Diajukan')

                                    <span class="badge bg-warning">
                                        Diajukan
                                    </span>

                                @elseif($item->status == 'Diproses')

                                    <span class="badge bg-info">
                                        Diproses
                                    </span>

                                @elseif($item->status == 'Disetujui')

                                    <span class="badge bg-success">
                                        Disetujui
                                    </span>

                                @elseif($item->status == 'Ditolak')

                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>

                                @else

                                    <span class="badge bg-primary">
                                        Dicairkan
                                    </span>

                                @endif

                            </td>


                            {{-- AKSI --}}
                            <td>

                                <div class="d-flex gap-1">

                                    {{-- DETAIL --}}
                                    <a
                                        href="{{ route('admin.pengajuan.show', $item->id) }}"
                                        class="btn btn-sm btn-info"
                                        title="Detail"
                                    >

                                        <i class="bi bi-eye"></i>

                                    </a>


                                    @if(Auth::user()->role === 'admin')

                                        {{-- EDIT --}}
                                        <a
                                            href="{{ route('admin.pengajuan.edit', $item->id) }}"
                                            class="btn btn-sm btn-warning"
                                            title="Edit"
                                        >

                                            <i class="bi bi-pencil"></i>

                                        </a>


                                        {{-- HAPUS --}}
                                        <form
                                            action="{{ route('admin.pengajuan.destroy', $item->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?\\n\\nData pengajuan yang dihapus tidak dapat dikembalikan.')"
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

                            <td colspan="8"
                                class="text-center">

                                Data pengajuan belum tersedia.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>


            {{-- ================================
                 PAGINATION
            ================================= --}}

            @if($pengajuan->hasPages())

                <div class="d-flex justify-content-center mt-4">

                    {{ $pengajuan->withQueryString()->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </div>

</div>


{{-- =================================================
     MODAL IMPORT EXCEL
================================================= --}}

<div class="modal fade"
     id="modalImportPengajuan"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Import Data Pengajuan
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>


            <form
                action="{{ route('admin.pengajuan.import') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf


                <div class="modal-body">

                    <div class="alert alert-info">

                        <strong>Kolom yang digunakan:</strong>

                        <ul class="mb-0 mt-2">

                            <li>Nama Peminjam</li>
                            <li>Jumlah Pinjaman</li>
                            <li>Tanggal Pencairan</li>

                        </ul>

                        <hr>

                        Kolom Excel lainnya akan
                        <strong>diabaikan oleh sistem</strong>.

                        <br><br>

                        Nomor pengajuan akan dibuat
                        <strong>otomatis</strong> dengan format:

                        <br>

                        <code>PGJ-0001</code>,
                        <code>PGJ-0002</code>,
                        <code>PGJ-0003</code>, dst.

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            File Excel
                        </label>

                        <input
                            type="file"
                            name="file"
                            class="form-control"
                            accept=".xlsx,.xls,.csv"
                            required
                        >

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>


                    <button
                        type="submit"
                        class="btn btn-success"
                    >

                        <i class="bi bi-upload"></i>
                        Import Sekarang

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection