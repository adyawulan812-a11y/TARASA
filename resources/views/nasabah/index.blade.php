@extends('layouts.app')

@section('title', 'Data Nasabah')

@section('content')

<div class="page-heading">

    <div class="d-flex justify-content-between align-items-center">

        <div>
            <h3>Data Nasabah</h3>

            <p class="text-muted">
                Database Nasabah BUMDesma Tarub LKD
            </p>
        </div>

    @if(Auth::user()->role === 'admin')

<div class="d-flex align-items-center gap-2 flex-wrap">

    {{-- TAMBAH NASABAH --}}
    <a href="{{ route('admin.nasabah.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Nasabah
    </a>

    {{-- IMPORT EXCEL DATA NASABAH --}}
    <a href="{{ route('admin.nasabah.import.form') }}"
       class="btn btn-success">
        <i class="bi bi-file-earmark-excel me-1"></i>
        Import Excel
    </a>

    {{-- IMPORT JUMLAH PENGAJUAN --}}
    <form action="{{ route('admin.nasabah.importJumlahPengajuan') }}"
          method="POST"
          enctype="multipart/form-data"
          id="formImportJumlah"
          class="m-0">

        @csrf

        <input type="file"
               name="file"
               id="fileJumlahPengajuan"
               accept=".xlsx,.xls,.csv"
               class="d-none"
               onchange="document.getElementById('formImportJumlah').submit();">

        <button type="button"
                class="btn btn-outline-success"
                onclick="document.getElementById('fileJumlahPengajuan').click();">
            <i class="bi bi-upload me-1"></i>
            Import Jumlah Pengajuan
        </button>

    </form>

</div>

@endif

    </div>

</div>


<div class="page-content">

    <div class="card">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.nasabah.index') }}">

                <div class="row">

                    <div class="col-md-5 mb-3">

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


                    <div class="col-md-3 mb-3">

                        <label>
                            Desa
                        </label>

                        <select name="desa"
                                class="form-select">

                            <option value="">
                                Semua Desa
                            </option>

                            @foreach($desa as $item)

                            <option value="{{ $item }}"
                                {{ request('desa') == $item ? 'selected' : '' }}>

                                {{ $item }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    <div class="col-md-2 mb-3">

                        <label>
                            Status
                        </label>

                        <select name="status"
                                class="form-select">

                            <option value="">
                                Semua
                            </option>

                            <option value="Aktif"
                                {{ request('status') == 'Aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="Tidak Aktif"
                                {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>

                        </select>

                    </div>


                    <div class="col-md-2 mb-3 d-flex align-items-end">

                        <button class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>
                            Cari

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <div class="card">

        <div class="card-header">

            <h4>Daftar Nasabah</h4>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                {{-- <table class="table table-striped"> --}}
<table id="tableNasabah" class="table table-striped">
                    <thead>

                        <tr>
                            <th>No</th>
                            <th>No Nasabah</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Tanggal Pencairan</th>
                            <th>Pekerjaan</th>
                            {{-- <th>Nama Ketua</th> --}}
                            <th>Ahli Waris</th>
                            <th>Alamat</th>
                            <th>Desa</th>
                            <th>Kelompok</th>
                            <th>Status</th>
                             <th>Jumlah Pengajuan</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

               <tbody>

    @forelse($nasabah as $item)

        <tr>

            {{-- NO --}}
            <td>
                {{-- {{ $nasabah->firstItem() + $loop->index }} --}}
                {{ $loop->iteration }}
            </td>

            {{-- NO NASABAH --}}
            <td>
                {{ $item->no_nasabah }}
            </td>

            {{-- NIK --}}
            <td>
                {{ $item->nik }}
            </td>

            {{-- NAMA --}}
            <td>
                {{ $item->nama }}
            </td>

           {{-- TANGGAL PENCAIRAN --}}
                 <td>
                    @if($item->tanggal_pencairan)
                        {{ \Carbon\Carbon::parse($item->tanggal_pencairan)
                            ->locale('id')
                            ->translatedFormat('d F Y') }}
                    @else
                        -
                    @endif
                </td>

            {{-- PEKERJAAN --}}
            <td>
                {{ $item->pekerjaan ?? '-' }}
            </td>

            {{-- NAMA KETUA --}}
            {{-- <td>
                {{ $item->nama_ketua ?? '-' }}
            </td> --}}

            {{-- AHLI WARIS --}}
            <td>
                {{ $item->ahli_waris ?? '-' }}
            </td>

            {{-- ALAMAT --}}
            <td>
                {{ $item->alamat ?? '-' }}
            </td>

            {{-- DESA --}}
            <td>
                {{ $item->desa ?? '-' }}
            </td>

               {{-- KELOMPOK --}}
            <td>
            @if($item->kelompok)
                <span class="badge bg-primary">
                    {{ $item->kelompok->nama_kelompok }}
                </span>
            @else
                <span class="text-muted">
                    -
                </span>
            @endif
            </td>

            {{-- STATUS --}}
            <td>
                @if($item->status === 'Aktif')

                    <span class="badge bg-success">
                        Aktif
                    </span>

                @else

                    <span class="badge bg-secondary">
                        Tidak Aktif
                    </span>

                @endif
            </td>

            {{-- JUMLAH PENGAJUAN --}}
           <td>
                Rp{{ number_format($item->jumlah_pengajuan, 0, ',', '.') }}
            </td>

            {{-- AKSI --}}
            <td>
                <div class="d-flex gap-1">

                    {{-- DETAIL --}}
                    <a
                        href="{{ route('admin.nasabah.show', $item->id) }}"
                        class="btn btn-sm btn-info"
                        title="Detail"
                    >
                        <i class="bi bi-eye"></i>
                    </a>


                    {{-- EDIT & HAPUS KHUSUS ADMIN --}}
                    @if(Auth::user()->role === 'admin')

                        {{-- EDIT --}}
                        <a
                            href="{{ route('admin.nasabah.edit', $item->id) }}"
                            class="btn btn-sm btn-warning"
                            title="Edit"
                        >
                            <i class="bi bi-pencil"></i>
                        </a>


                        {{-- HAPUS --}}
                     <form
                        action="{{ route('admin.nasabah.destroy', $item->id) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus nasabah {{ $item->nama }}?\\n\\nData nasabah yang dihapus tidak dapat dikembalikan.')"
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

            <td colspan="11" class="text-center">
                Data nasabah belum tersedia.
            </td>

        </tr>

    @endforelse

</tbody>

                </table>

            </div>


            {{-- <div class="mt-3">

                {{ $nasabah->links() }}

            </div> --}}

        </div>

    </div>

</div>

@endsection