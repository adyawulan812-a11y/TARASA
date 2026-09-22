@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold">
                {{ $kelompok->nama_kelompok }}
            </h3>

            <p class="text-muted">
                Desa {{ $kelompok->desa }}
            </p>
        </div>

        <a href="{{ route('admin.kelompok.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </div>


    {{-- INFORMASI KELOMPOK --}}

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="row">

                <div class="col-md-3">
                    <small class="text-muted">
                        Nama Kelompok
                    </small>

                    <h5>
                        {{ $kelompok->nama_kelompok }}
                    </h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">
                        Desa
                    </small>

                    <h5>
                        {{ $kelompok->desa }}
                    </h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">
                        Ketua
                    </small>

                    <h5>
                        {{ $kelompok->ketua ?? '-' }}
                    </h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">
                        Jumlah Anggota
                    </small>

                    <h5>
                         {{ $kelompok->nasabah->count() }}
                        Jumlah Anggota
                    </h5>
                </div>

            </div>

        </div>

    </div>


    {{-- ANGGOTA --}}
<div class="card shadow-sm mb-4">

    <div class="card-header">
        <h5 class="mb-0">
            Anggota Kelompok
        </h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No. Nasabah</th>
                        <th>Nama Nasabah</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($kelompok->nasabah as $nasabah)

                        <tr>
                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $nasabah->no_nasabah ?? '-' }}
                            </td>

                            <td>
                                {{ $nasabah->nama ?? '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center">
                                Belum ada anggota.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


   {{-- PENGAJUAN ANGGOTA --}}
<div class="card mt-4">

    <div class="card-header">
        <h4 class="card-title mb-0">
            <i class="bi bi-file-earmark-text me-2"></i>
            Pengajuan Anggota
        </h4>
    </div>

    <div class="card-body">

        @php
            $totalPengajuan = $kelompok->nasabah
                ->flatMap->pengajuan
                ->count();

            $totalDana = $kelompok->nasabah
                ->flatMap->pengajuan
                ->sum('jumlah_pengajuan');
        @endphp

        {{-- RINGKASAN --}}
        <div class="row mb-4">

            <div class="col-md-6">
                <div class="border rounded p-3">
                    <small class="text-muted">
                        Jumlah Pengajuan
                    </small>

                    <h4 class="mb-0">
                        {{ $totalPengajuan }} Pengajuan
                    </h4>
                </div>
            </div>

            <div class="col-md-6">
                <div class="border rounded p-3">
                    <small class="text-muted">
                        Total Dana Diajukan
                    </small>

                    <h4 class="mb-0">
                        Rp {{ number_format($totalDana, 0, ',', '.') }}
                    </h4>
                </div>
            </div>

        </div>

        {{-- SEARCH & FILTER --}}
<div class="row g-2 mb-4">

    {{-- SEARCH --}}
    <div class="col-md-6">

        <label class="form-label">
            Cari Nasabah
        </label>

        <div class="input-group">

            <span class="input-group-text">
                <i class="bi bi-search"></i>
            </span>

            <input
                type="text"
                id="searchPengajuan"
                class="form-control"
                placeholder="Cari no. nasabah atau nama..."
            >

        </div>

    </div>


    {{-- FILTER STATUS --}}
    <div class="col-md-4">

        <label class="form-label">
            Status Pengajuan
        </label>

        <select id="filterStatus" class="form-select">

            <option value="">Semua Status</option>
            <option value="Diajukan">Diajukan</option>
            <option value="Diproses">Diproses</option>
            <option value="Disetujui">Disetujui</option>
            <option value="Ditolak">Ditolak</option>
            <option value="Dicairkan">Dicairkan</option>

        </select>

    </div>


    {{-- RESET --}}
    <div class="col-md-2 d-flex align-items-end">

        <button
            type="button"
            id="resetFilter"
            class="btn btn-secondary w-100"
        >
            <i class="bi bi-arrow-counterclockwise me-1"></i>
            Reset
        </button>

    </div>

</div>

        @if($totalPengajuan > 0)

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>No. Nasabah</th>
                            <th>Nama Nasabah</th>
                            <th>Jumlah Pengajuan</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                  <tbody id="pengajuanTableBody">

    @php
        $no = 1;
    @endphp

    @foreach($kelompok->nasabah as $nasabah)

        @foreach($nasabah->pengajuan as $pengajuan)

            <tr class="pengajuan-row"
                data-search="{{ strtolower($nasabah->no_nasabah . ' ' . $nasabah->nama) }}"
                data-status="{{ $pengajuan->status }}">

                <td>{{ $no++ }}</td>

                <td>
                    {{ $nasabah->no_nasabah }}
                </td>

                <td>
                    {{ $nasabah->nama }}
                </td>

                <td>
                    <strong>
                        Rp {{ number_format($pengajuan->jumlah_pengajuan, 0, ',', '.') }}
                    </strong>
                </td>

                <td>
                    {{ $pengajuan->tanggal_pengajuan
                        ? $pengajuan->tanggal_pengajuan->format('d-m-Y')
                        : '-' }}
                </td>

                <td>
                    @if($pengajuan->status == 'Diajukan')

                        <span class="badge bg-warning">
                            Diajukan
                        </span>

                    @elseif($pengajuan->status == 'Diproses')

                        <span class="badge bg-info">
                            Diproses
                        </span>

                    @elseif($pengajuan->status == 'Disetujui')

                        <span class="badge bg-success">
                            Disetujui
                        </span>

                    @elseif($pengajuan->status == 'Ditolak')

                        <span class="badge bg-danger">
                            Ditolak
                        </span>

                    @elseif($pengajuan->status == 'Dicairkan')

                        <span class="badge bg-primary">
                            Dicairkan
                        </span>

                    @else

                        <span class="badge bg-secondary">
                            {{ $pengajuan->status ?? '-' }}
                        </span>

                    @endif
                </td>

            </tr>

        @endforeach

    @endforeach

</tbody>

                </table>

            </div>

        @else

            <div class="alert alert-info mb-0">
                <i class="bi bi-info-circle me-2"></i>
                Belum ada anggota kelompok yang mengajukan pinjaman.
            </div>

        @endif

    </div>

</div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchPengajuan');
    const filterStatus = document.getElementById('filterStatus');
    const resetButton = document.getElementById('resetFilter');
    const rows = document.querySelectorAll('.pengajuan-row');

    function filterPengajuan() {

        const search = searchInput.value.toLowerCase().trim();
        const status = filterStatus.value;

        rows.forEach(function (row) {

            const dataSearch = row.dataset.search;
            const dataStatus = row.dataset.status;

            const cocokSearch = dataSearch.includes(search);
            const cocokStatus = status === '' || dataStatus === status;

            row.style.display =
                cocokSearch && cocokStatus ? '' : 'none';

        });
    }

    searchInput.addEventListener('input', filterPengajuan);

    filterStatus.addEventListener('change', filterPengajuan);

    resetButton.addEventListener('click', function () {

        searchInput.value = '';
        filterStatus.value = '';

        filterPengajuan();

    });

});
</script>

@endsection