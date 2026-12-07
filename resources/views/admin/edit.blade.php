@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --nz-primary: #1A5FB8;
        --nz-primary-dk: #124a94;
        --nz-primary-soft: #e3edfa;
        --nz-ink: #1a2c42;
        --nz-text: #34465c;
        --nz-muted: #5f6f82;
        --nz-line: #e2e8f0;
        --nz-mist: #f2f5fa;
    }

    .user-form-page {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--nz-text);
    }

    /* ===== Panel judul ===== */
    .user-form-page .page-heading {
        margin-bottom: 1.5rem;
        padding: 20px 26px;
        background: #eef4fd;
        border: 1px solid #d9e6f8;
        border-radius: 16px;
        box-shadow: inset 6px 0 0 var(--nz-primary);
    }

    .user-form-page .page-heading h3 {
        margin-bottom: 4px;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--nz-ink);
    }

    .user-form-page .page-heading .text-subtitle {
        margin-bottom: 0;
        font-size: 14px;
        color: var(--nz-muted) !important;
    }

    /* ===== Kartu ===== */
    .user-form-page .card {
        max-width: 760px;
        border: 1px solid var(--nz-line);
        border-top: 4px solid var(--nz-primary);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(26, 95, 184, 0.06);
        overflow: hidden;
    }

    .user-form-page .card-header {
        background: #fff;
        border-bottom: 1px solid var(--nz-line);
        padding: 20px 26px;
    }

    .user-form-page .card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: var(--nz-ink);
    }

    .user-form-page .card-title::before {
        content: "";
        display: inline-block;
        width: 10px;
        height: 10px;
        margin-right: 10px;
        border-radius: 50%;
        background: var(--nz-primary);
        box-shadow: 0 0 0 4px var(--nz-primary-soft);
    }

    .user-form-page .card-body {
        padding: 26px;
    }

    /* ===== Form ===== */
    .user-form-page .form-label {
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 600;
        color: var(--nz-text);
    }

    .user-form-page .form-control,
    .user-form-page .form-select {
        border: 1px solid #d3dcea;
        border-radius: 10px;
        padding: 0.62rem 0.9rem;
        font-size: 14px;
        color: var(--nz-ink);
        background-color: #fff;
    }

    .user-form-page .form-control::placeholder {
        color: #98a5b6;
    }

    .user-form-page .form-control:focus,
    .user-form-page .form-select:focus {
        border-color: var(--nz-primary);
        box-shadow: 0 0 0 0.22rem rgba(26, 95, 184, 0.15);
    }

    .user-form-page .form-control.is-invalid,
    .user-form-page .form-select.is-invalid {
        border-color: #d9453a;
    }

    .user-form-page .form-control.is-invalid:focus,
    .user-form-page .form-select.is-invalid:focus {
        box-shadow: 0 0 0 0.22rem rgba(217, 69, 58, 0.15);
    }

    .user-form-page .invalid-feedback {
        font-size: 12.5px;
        font-weight: 500;
        color: #b4332b;
    }

    .user-form-page .form-hint {
        display: block;
        margin-top: 6px;
        font-size: 12.5px;
        color: var(--nz-muted) !important;
    }

    .user-form-page .form-actions {
        padding-top: 20px;
        border-top: 1px dashed var(--nz-line);
    }

    /* ===== Tombol ===== */
    .user-form-page .btn {
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        padding: 0.58rem 1.15rem;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .user-form-page .btn:focus-visible {
        box-shadow: 0 0 0 0.2rem rgba(26, 95, 184, 0.25);
    }

    .user-form-page .btn-primary {
        background: var(--nz-primary);
        border-color: var(--nz-primary);
        color: #fff;
    }

    .user-form-page .btn-primary:hover,
    .user-form-page .btn-primary:focus,
    .user-form-page .btn-primary:active {
        background: var(--nz-primary-dk);
        border-color: var(--nz-primary-dk);
        color: #fff;
    }

    .user-form-page .btn-secondary {
        background: var(--nz-mist);
        border-color: var(--nz-line);
        color: var(--nz-text);
    }

    .user-form-page .btn-secondary:hover,
    .user-form-page .btn-secondary:focus,
    .user-form-page .btn-secondary:active {
        background: #e6ecf5;
        border-color: #d3dcea;
        color: var(--nz-ink);
    }

    /* ===== Responsif ===== */
    @media (max-width: 767px) {
        .user-form-page .page-heading { padding: 16px 18px; }
        .user-form-page .page-heading h3 { font-size: 22px; }
        .user-form-page .card-header { padding: 16px 18px; }
        .user-form-page .card-body { padding: 18px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .user-form-page .btn { transition: none; }
    }
</style>

<div class="user-form-page">

    <div class="page-heading">
        <h3>Edit User</h3>
        <p class="text-subtitle text-muted">
            Perbarui informasi akun pengguna
        </p>
    </div>

    <div class="page-content">

        <div class="card">

            <div class="card-header">
                <h4 class="card-title">Form Edit User</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('admin.user.update', $user->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    {{-- NAMA --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>

                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>

                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}"
                               required>

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- ROLE --}}
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>

                        <select id="role"
                                name="role"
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
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PASSWORD BARU --}}
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>

                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Kosongkan jika tidak ingin mengubah password">

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="form-hint text-muted">
                            Kosongkan jika password tidak ingin diubah.
                        </small>
                    </div>

                    {{-- KONFIRMASI PASSWORD --}}
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            Konfirmasi Password Baru
                        </label>

                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password baru">
                    </div>

                    <div class="d-flex gap-2 form-actions">

                        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
