@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')

<div class="page-heading">

    <h3>Kelola User</h3>

    <p class="text-subtitle text-muted">
        Pengelolaan akun pengguna sistem TARASA
    </p>

</div>

<div class="page-content">

    {{-- ALERT SUCCESS --}}
    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- ALERT ERROR --}}
    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif


    <div class="card">

        <div class="card-header">

            <div class="d-flex justify-content-between align-items-center">

                <h4 class="card-title mb-0">
                    Daftar User
                </h4>

                <a href="{{ route('admin.user.create') }}"
                   class="btn btn-primary">

                    <i class="bi bi-person-plus me-1"></i>

                    Tambah User

                </a>

            </div>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped">

                    <thead>

                        <tr>

                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $user)

                            <tr>

                                <td>
                                    {{ $users->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $user->name }}
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>

                                    @if($user->role === 'admin')

                                        <span class="badge bg-primary">
                                            Admin
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Karyawan
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ $user->created_at
                                        ? $user->created_at->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>

                                    <div class="d-flex gap-1">

                                        <a href="{{ route('admin.user.edit', $user->id) }}"
                                           class="btn btn-sm btn-warning">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>


                                        @if($user->id !== auth()->id())

                                            <form action="{{ route('admin.user.destroy', $user->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus user ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center">

                                    Belum ada data user.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            @if($users->hasPages())

                <div class="mt-3">

                    {{ $users->withQueryString()->links() }}

                </div>

            @endif

        </div>

    </div>

</div>

@endsection