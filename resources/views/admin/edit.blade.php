@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

<div class="page-heading">

    <h3>Edit User</h3>

    <p class="text-subtitle text-muted">
        Perbarui informasi akun pengguna
    </p>

</div>

<div class="page-content">

    <div class="card">

        <div class="card-header">

            <h4 class="card-title">
                Form Edit User
            </h4>

        </div>


        <div class="card-body">

            <form action="{{ route('admin.user.update', $user->id) }}"
                  method="POST">

                @csrf
                @method('PUT')


                {{-- NAMA --}}
                <div class="mb-3">

                    <label class="form-label">
                        Nama
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}"
                           required>

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- EMAIL --}}
                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}"
                           required>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- ROLE --}}
                <div class="mb-3">

                    <label class="form-label">
                        Role
                    </label>

                    <select name="role"
                            class="form-select @error('role') is-invalid @enderror"
                            required>

                        <option value="admin"
                            {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="karyawan"
                            {{ old('role', $user->role) == 'karyawan' ? 'selected' : '' }}>
                            Karyawan
                        </option>

                    </select>

                    @error('role')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- PASSWORD BARU --}}
                <div class="mb-3">

                    <label class="form-label">
                        Password Baru
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Kosongkan jika tidak ingin mengubah password">

                    <small class="text-muted">
                        Kosongkan jika password tidak ingin diubah.
                    </small>

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- KONFIRMASI PASSWORD --}}
                <div class="mb-4">

                    <label class="form-label">
                        Konfirmasi Password Baru
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password baru">

                </div>


                <div class="d-flex gap-2">

                    <a href="{{ route('admin.user.index') }}"
                       class="btn btn-secondary">

                        Kembali

                    </a>

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-save me-1"></i>

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection