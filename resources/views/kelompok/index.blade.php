@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Data Kelompok</h3>
        <p class="text-muted mb-0">
            Data kelompok usaha masyarakat
        </p>
    </div>

    <a href="{{ route('admin.kelompok.create') }}"
       class="btn btn-primary">
        + Tambah Kelompok
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body">

        {{-- SEARCH --}}
        <form action="{{ route('admin.kelompok.index') }}"
              method="GET"
              class="mb-3">

            <div class="input-group">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama kelompok, desa, atau ketua..."
                       value="{{ request('search') }}">

                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i>
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('admin.kelompok.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                @endif

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Kelompok/Ketua</th>
                        <th>Desa</th>
                        {{-- <th>Jumlah Anggota</th> --}}
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($kelompok as $item)

                        <tr>
                            <td>{{ $kelompok->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>
                                    {{ $item->nama_kelompok }}
                                </strong>
                            </td>

                            <td>
                                {{ $item->desa }}
                            </td>

                            {{-- <td>
                                <strong>
                                    {{ $item->nasabah_count }}
                                </strong>
                                Orang
                            </td> --}}

                            <td>
                                <a href="{{ route('admin.kelompok.show', $item->id) }}"
                                   class="btn btn-sm btn-info">
                                    Detail
                                </a>

                                <a href="{{ route('admin.kelompok.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                @if(request('search'))
                                    Data kelompok dengan kata
                                    "<strong>{{ request('search') }}</strong>"
                                    tidak ditemukan.
                                @else
                                    Belum ada data kelompok.
                                @endif
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

      {{-- PAGINATION --}}
@if($kelompok->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3">

        <div class="text-muted">
            Menampilkan
            <strong>{{ $kelompok->firstItem() }}</strong>
            -
            <strong>{{ $kelompok->lastItem() }}</strong>
            dari
            <strong>{{ $kelompok->total() }}</strong>
            data
        </div>

        <div>
            {{ $kelompok->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endif
    </div>
</div>
</div>

@endsection
