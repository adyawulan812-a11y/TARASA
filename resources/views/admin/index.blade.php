@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --nz-primary: #1A5FB8;
        --nz-primary-dk: #124a94;
        --nz-primary-soft: #e3edfa;
        --nz-primary-soft-2: #d2e1f7;
        --nz-ink: #1a2c42;
        --nz-text: #34465c;
        --nz-muted: #5f6f82;
        --nz-line: #e2e8f0;
        --nz-mist: #f2f5fa;
        --nz-green-dk: #157a52;
        --nz-green-soft: #e0f4ea;
        --nz-violet: #6d4bb5;
    }

    .user-page {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--nz-text);
    }

    /* ===== Panel judul ===== */
    .user-page .page-heading {
        margin-bottom: 1.5rem;
        padding: 20px 26px;
        background: #eef4fd;
        border: 1px solid #d9e6f8;
        border-radius: 16px;
        box-shadow: inset 6px 0 0 var(--nz-primary);
    }

    .user-page .page-heading h3 {
        margin-bottom: 4px;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--nz-ink);
    }

    .user-page .page-heading .text-subtitle {
        margin-bottom: 0;
        font-size: 14px;
        color: var(--nz-muted) !important;
    }

    /* ===== Kartu ===== */
    .user-page .card {
        border: 1px solid var(--nz-line);
        border-top: 4px solid var(--nz-primary);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(26, 95, 184, 0.06);
        overflow: hidden;
    }

    .user-page .card-header {
        background: #fff;
        border-bottom: 1px solid var(--nz-line);
        padding: 20px 26px;
    }

    .user-page .card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: var(--nz-ink);
    }

    .user-page .card-title::before {
        content: "";
        display: inline-block;
        width: 10px;
        height: 10px;
        margin-right: 10px;
        border-radius: 50%;
        background: var(--nz-primary);
        box-shadow: 0 0 0 4px var(--nz-primary-soft);
    }

    .user-page .card-body {
        padding: 26px;
    }

    /* ===== Tombol ===== */
    .user-page .btn {
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        padding: 0.58rem 1.15rem;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    .user-page .btn:focus-visible {
        box-shadow: 0 0 0 0.2rem rgba(26, 95, 184, 0.25);
    }

    .user-page .btn-primary {
        background: var(--nz-primary);
        border-color: var(--nz-primary);
        color: #fff;
    }

    .user-page .btn-primary:hover,
    .user-page .btn-primary:focus,
    .user-page .btn-primary:active {
        background: var(--nz-primary-dk);
        border-color: var(--nz-primary-dk);
        color: #fff;
    }

    /* tombol aksi kecil (edit, hapus) */
    .user-page .btn.btn-sm {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 9px;
        font-size: 15px;
    }

    .user-page .btn-sm.btn-warning {
        background: #fdeccc;
        color: #9a5f00;
    }

    .user-page .btn-sm.btn-warning:hover {
        background: #f2a93b;
        color: #4a2f00;
    }

    .user-page .btn-sm.btn-danger {
        background: #fde6e6;
        color: #c0392b;
    }

    .user-page .btn-sm.btn-danger:hover {
        background: #d9453a;
        color: #fff;
    }

    /* ===== Alert ===== */
    .user-page .alert {
        border: 0;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 14px;
        font-weight: 500;
    }

    .user-page .alert-success {
        background: var(--nz-green-soft);
        color: var(--nz-green-dk);
    }

    .user-page .alert-danger {
        background: #fde8e8;
        color: #8f2a24;
    }

    /* ===== Tabel ===== */
    .user-page .table-responsive {
        border: 1px solid var(--nz-line);
        border-radius: 12px;
    }

    .user-page .table {
        --bs-table-striped-bg: #f6f9fd;
        --bs-table-hover-bg: #eef4fc;
        margin-bottom: 0;
        color: var(--nz-text);
    }

    .user-page .table thead th {
        background: #eaf1fb;
        color: var(--nz-primary-dk);
        font-size: 13px;
        font-weight: 700;
        padding: 14px 16px;
        border-bottom: 1px solid #d6e3f6;
        white-space: nowrap;
    }

    .user-page .table tbody td {
        padding: 14px 16px;
        font-size: 13.5px;
        vertical-align: middle;
        border-bottom: 1px solid #edf1f7;
        font-variant-numeric: tabular-nums;
    }

    .user-page .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .user-page .table-striped > tbody > tr:hover > * {
        background-color: var(--bs-table-hover-bg);
        color: var(--nz-text);
    }

    .user-page .table th:nth-child(1),
    .user-page .table td:nth-child(1) {
        width: 60px;
        text-align: center;
        color: var(--nz-muted);
        font-weight: 600;
    }

    .user-page .table td:nth-child(2) {
        font-weight: 700;
        color: var(--nz-ink);
    }

    .user-page .table td:nth-child(3) {
        color: var(--nz-primary-dk);
        overflow-wrap: anywhere;
    }

    .user-page .table td:nth-child(5) {
        color: var(--nz-violet);
        white-space: nowrap;
    }

    .user-page .table tbody td[colspan] {
        padding: 40px 16px;
        text-align: center;
        font-weight: 500;
        color: var(--nz-muted);
    }

    /* ===== Badge ===== */
    .user-page .badge {
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .user-page .badge.bg-primary {
        background-color: var(--nz-primary-soft) !important;
        color: var(--nz-primary) !important;
    }

    .user-page .badge.bg-secondary {
        background-color: #eceff4 !important;
        color: #5b6a7d !important;
    }

    /* ===== Pagination ===== */
    .user-page .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .user-page .pagination .page-link {
        border: 1px solid var(--nz-line);
        border-radius: 9px !important;
        color: var(--nz-primary);
        font-size: 13px;
        font-weight: 600;
        padding: 7px 13px;
    }

    .user-page .pagination .page-link:hover {
        background: var(--nz-primary-soft);
        border-color: var(--nz-primary-soft-2);
        color: var(--nz-primary-dk);
    }

    .user-page .pagination .page-item.active .page-link {
        background: var(--nz-primary);
        border-color: var(--nz-primary);
        color: #fff;
    }

    .user-page .pagination .page-item.disabled .page-link {
        background: var(--nz-mist);
        color: #9aa7b8;
    }

    /* ===== Responsif ===== */
    @media (max-width: 767px) {
        .user-page .page-heading { padding: 16px 18px; }
        .user-page .page-heading h3 { font-size: 22px; }
        .user-page .card-header { padding: 16px 18px; }
        .user-page .card-body { padding: 18px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .user-page .btn { transition: none; }
    }
</style>

<div class="user-page">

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
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <h4 class="card-title mb-0">Daftar User</h4>

                    <a href="{{ route('admin.user.create') }}" class="btn btn-primary">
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
                                    <td>{{ $users->firstItem() + $loop->index }}</td>

                                    <td>{{ $user->name }}</td>

                                    <td>{{ $user->email }}</td>

                                    <td>
                                        @if($user->role === 'admin')
                                            <span class="badge bg-primary">Admin</span>
                                        @else
                                            <span class="badge bg-secondary">Karyawan</span>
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
                                               class="btn btn-sm btn-warning"
                                               title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('admin.user.destroy', $user->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus user ini?')">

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
                                    <td colspan="6">Belum ada data user.</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                @if($users->hasPages())
                    <div class="mt-4">
                        {{ $users->withQueryString()->links() }}
                    </div>
                @endif

            </div>

        </div>

    </div>

</div>

@endsection
