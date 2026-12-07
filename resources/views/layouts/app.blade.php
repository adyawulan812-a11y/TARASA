<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'TARASA - Tarub Akses Nasabah')</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('backend/css/bootstrap.css') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('backend/vendors/bootstrap-icons/bootstrap-icons.css') }}">

    <!-- Iconly -->
    <link rel="stylesheet" href="{{ asset('backend/vendors/iconly/bold.css') }}">

    <!-- Perfect Scrollbar -->
    <link rel="stylesheet" href="{{ asset('backend/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">

    <!-- Simple Datatables -->
    <link rel="stylesheet" href="{{ asset('backend/vendors/simple-datatables/style.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('backend/css/app.css') }}">

    <style>
        :root {
            --navy: #0A2A52;
            --blue-900: #0F3D7A;
            --blue-700: #1A5FB8;
            --blue-500: #2F80E8;
            --blue-400: #5AA2F2;
            --blue-200: #BBD9FA;
            --blue-100: #E3F0FF;
            --blue-50: #F3F8FF;
            --ink: #12233D;
            --ink-soft: #4F6381;
            --line: #D9E6F6;
            --bs-primary: #2F80E8;
            --bs-primary-rgb: 47, 128, 232;
        }

        body, button, input, select, textarea,
        h1, h2, h3, h4, h5, h6,
        .btn, .form-control, .form-select {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        body {
            background: var(--blue-50);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: var(--blue-700);
        }

        a:hover {
            color: var(--blue-500);
        }

        /* =====================================
           SIDEBAR
        ===================================== */

        #sidebar .sidebar-wrapper {
            background: linear-gradient(
                170deg,
                var(--navy) 0%,
                var(--blue-900) 58%,
                var(--blue-700) 100%
            );
            border-radius: 0 28px 28px 0;
            box-shadow: 20px 0 50px rgba(10, 42, 82, .14);
        }

        #sidebar .sidebar-wrapper::before {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            right: -170px;
            top: -120px;
            border-radius: 50%;
            border: 1px solid rgba(187, 217, 250, .2);
            pointer-events: none;
        }

        #sidebar .sidebar-header {
            padding: 28px 24px 14px;
        }

        /* LOGO TARASA */
        .t-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
        }

        .t-brand-mark {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 10px 22px rgba(4, 20, 45, .3);
            overflow: hidden;
        }

        #sidebar .t-brand-mark img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            display: block;
        }

        .t-brand-name {
            font-weight: 800;
            font-size: 25px;
            letter-spacing: -.04em;
            color: #fff;
        }

        #sidebar .sidebar-hide {
            color: #fff;
        }

        #sidebar .menu {
            margin-top: 10px;
            padding: 0;
        }

        #sidebar .sidebar-title {
            padding: 16px 28px 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--blue-200);
            opacity: .8;
        }

        #sidebar .menu .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 3px 16px;
            padding: 12px 15px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 600;
            color: var(--blue-200);
            background: transparent;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }

        #sidebar .menu .sidebar-link i {
            font-size: 18px;
            color: inherit;
        }

        #sidebar .menu .sidebar-link span {
            margin: 0;
            color: inherit;
        }

        #sidebar .menu .sidebar-link:hover {
            background: rgba(255, 255, 255, .1);
            color: #fff;
        }

        #sidebar .menu .sidebar-item.active .sidebar-link {
            color: #fff;
            background: linear-gradient(
                135deg,
                var(--blue-500) 0%,
                var(--blue-700) 100%
            );
            box-shadow:
                0 10px 20px rgba(4, 20, 45, .3),
                inset 0 1px 0 rgba(255, 255, 255, .25);
        }

        #sidebar .menu .sidebar-link:focus-visible {
            outline: 2px solid var(--blue-200);
            outline-offset: 2px;
        }

        /* =====================================
           HEADER
        ===================================== */

        #main header .burger-btn {
            color: var(--navy);
        }

        .t-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            box-shadow: 0 0 0 2px var(--blue-200);
        }

        /* =====================================
           KONTEN
        ===================================== */

        .page-heading h3 {
            font-weight: 800;
            letter-spacing: -.04em;
            color: var(--navy);
        }

        .card {
            border: 1px solid var(--line);
            border-radius: 20px;
            box-shadow: 0 10px 28px rgba(26, 95, 184, .07);
        }

        .card .card-header {
            background: transparent;
            border-bottom: 1px solid var(--line);
        }

        .card .card-title {
            font-weight: 800;
            letter-spacing: -.02em;
            color: var(--navy);
        }

        .btn {
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-primary {
            border: 0;
            background: linear-gradient(
                135deg,
                var(--blue-500) 0%,
                var(--blue-700) 100%
            );
            box-shadow: 0 8px 18px rgba(26, 95, 184, .25);
            transition: transform .2s ease, filter .2s ease;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: linear-gradient(
                135deg,
                var(--blue-500) 0%,
                var(--blue-700) 100%
            );
            filter: brightness(1.07);
            transform: translateY(-1px);
        }

        .btn-outline-primary {
            color: var(--blue-700);
            border-color: var(--blue-500);
        }

        .btn-outline-primary:hover {
            background: var(--blue-500);
            border-color: var(--blue-500);
            color: #fff;
        }

        .bg-primary {
            background-color: var(--blue-500) !important;
        }

        .text-primary {
            color: var(--blue-700) !important;
        }

        .bg-light-primary {
            background-color: var(--blue-100) !important;
        }

        .form-control,
        .form-select {
            border: 1.5px solid var(--line);
            border-radius: 12px;
            background-color: var(--blue-50);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--blue-500);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(47, 128, 232, .16);
        }

        .table thead th {
            background: var(--blue-50);
            color: var(--navy);
            font-weight: 700;
            border-bottom: 1px solid var(--line);
        }

        .table > tbody > tr:hover > * {
            background: var(--blue-50);
        }

        .dataTable-pagination .active a,
        .dataTable-pagination .active a:hover,
        .page-item.active .page-link {
            background-color: var(--blue-500);
            border-color: var(--blue-500);
            color: #fff;
        }

        .dropdown-menu {
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 18px 40px rgba(26, 95, 184, .16);
        }

        .alert {
            border-radius: 14px;
        }

        .swal2-popup {
            border-radius: 22px;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        footer .footer {
            color: var(--ink-soft) !important;
        }

        @media (max-width: 1199px) {
            #sidebar .sidebar-wrapper {
                border-radius: 0 24px 24px 0;
            }
        }

        @media (max-width: 400px) {
            .t-brand-mark {
                width: 52px;
                height: 52px;
            }

            #sidebar .t-brand-mark img {
                width: 43px;
                height: 43px;
            }

            .t-brand-name {
                font-size: 22px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div id="app">

    <!-- SIDEBAR -->
    <div id="sidebar" class="active">

        <div class="sidebar-wrapper active">

            <div class="sidebar-header">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="logo">
                        <a href="{{ route('admin.dashboard') }}" class="t-brand">

                            <span class="t-brand-mark">
                                <img src="{{ asset('assets/img/logobumdes.jpeg') }}"
                                     alt="Logo TARASA">
                            </span>

                            <span class="t-brand-name">TARASA</span>

                        </a>
                    </div>

                    <div class="toggler">
                        <a href="#" class="sidebar-hide d-xl-none d-block">
                            <i class="bi bi-x bi-middle"></i>
                        </a>
                    </div>

                </div>
            </div>

            <!-- MENU SIDEBAR -->
            <div class="sidebar-menu">
                <ul class="menu">

                    <li class="sidebar-title">Menu utama</li>

                    <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('admin.nasabah.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.nasabah.index') }}" class="sidebar-link">
                            <i class="bi bi-people-fill"></i>
                            <span>Data Nasabah</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('admin.kelompok.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.kelompok.index') }}" class="sidebar-link">
                            <i class="bi bi-diagram-3-fill"></i>
                            <span>Data Kelompok</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.laporan.index') }}" class="sidebar-link">
                            <i class="bi bi-file-earmark-bar-graph-fill"></i>
                            <span>Laporan</span>
                        </a>
                    </li>

                    @auth
                        @if(Auth::user()->role === 'admin')
                            <li class="sidebar-item {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.user.index') }}" class="sidebar-link">
                                    <i class="bi bi-person-badge-fill"></i>
                                    <span>Kelola User</span>
                                </a>
                            </li>
                        @endif
                    @endauth

                    <li class="sidebar-item {{ request()->routeIs('admin.about') ? 'active' : '' }}">
                        <a href="{{ route('admin.about') }}" class="sidebar-link">
                            <i class="bi bi-info-circle"></i>
                            <span>About Us</span>
                        </a>
                    </li>

                </ul>
            </div>

            <button class="sidebar-toggler btn x" type="button">
                <i data-feather="x"></i>
            </button>

        </div>
    </div>

    <!-- MAIN -->
    <div id="main">

        <!-- HEADER -->
        <header class="mb-3">
            <div class="d-flex justify-content-between align-items-center">

                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>

                @auth
                    <div class="dropdown ms-auto">

                        <a href="#"
                           class="d-flex align-items-center text-decoration-none dropdown-toggle"
                           id="dropdownUser"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">

                            @if(Auth::user()->photo)
                                <img src="{{ asset(Auth::user()->photo) }}"
                                     alt="User"
                                     class="t-avatar"
                                     onerror="this.onerror=null; this.src='{{ asset('assets/img/logobumdes.jpeg') }}';">
                            @else
                                <img src="{{ asset('assets/img/logobumdes.jpeg') }}"
                                     alt="User"
                                     class="t-avatar">
                            @endif

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow"
                            aria-labelledby="dropdownUser">

                            <li>
                                <div class="dropdown-item">
                                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                                    <small class="text-muted">
                                        {{ ucfirst(Auth::user()->role ?? 'User') }}
                                    </small>
                                </div>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            @if(Route::has('admin.profile'))
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.profile') }}">
                                        <i class="bi bi-person me-2"></i>
                                        Profil Saya
                                    </a>
                                </li>
                            @endif

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Keluar
                                    </button>
                                </form>
                            </li>

                        </ul>
                    </div>
                @endauth

            </div>
        </header>

        <!-- PAGE CONTENT -->
        <div class="page-content">

            <!-- NOTIFIKASI SUKSES -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            <!-- NOTIFIKASI ERROR -->
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            <!-- VALIDATION ERROR -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terdapat kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </div>

        <!-- FOOTER -->
        <footer>
            <div class="footer clearfix mb-0 text-muted">

                <div class="float-start">
                    <p>2026 &copy; TARASA</p>
                </div>

                <div class="float-end">
                     <p>Dikembangkan oleh Mahasiswa Universitas Bina Sarana Informatika Kampus Kota Tegal</p>
                </div>

            </div>
        </footer>

    </div>
</div>

<!-- JAVASCRIPT -->
<script src="{{ asset('backend/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('backend/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('backend/vendors/apexcharts/apexcharts.js') }}"></script>
<script src="{{ asset('backend/js/main.js') }}"></script>
<script src="{{ asset('backend/vendors/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('backend/vendors/simple-datatables/simple-datatables.js') }}"></script>

<!-- DATATABLE -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const tables = [
        "#tableUser",
        "#tableRiwayat",
        "#tableLaporan",
        "#tableKelompokLaporan"
    ];

    tables.forEach(function (selector) {

        const table = document.querySelector(selector);

        if (table && typeof simpleDatatables !== 'undefined') {

            new simpleDatatables.DataTable(table, {
                searchable: false,
                perPage: 10,
                perPageSelect: [5, 10, 20, 50],
                labels: {
                    placeholder: "Cari...",
                    perPage: "{select} data per halaman",
                    noRows: "Data tidak ditemukan",
                    info: "Menampilkan {start} sampai {end} dari {rows} data"
                }
            });

        }

    });

});
</script>

<!-- SWEETALERT SUCCESS -->
@if(session('success'))
<script>
document.addEventListener("DOMContentLoaded", function () {

    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: @json(session('success')),
        confirmButtonText: 'OK',
        confirmButtonColor: '#2F80E8'
    });

});
</script>
@endif

<!-- KONFIRMASI HAPUS -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll('.show_confirm').forEach(function (button) {

        button.addEventListener('click', function (event) {

            event.preventDefault();

            const form = this.closest('form');

            if (!form) return;

            const nama = this.dataset.konfDelete || 'data ini';

            Swal.fire({

                title: 'Konfirmasi Hapus Data?',

                html: 'Data <strong>' + nama +
                      '</strong> akan dihapus dan tidak dapat dikembalikan!',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#E5484D',

                cancelButtonColor: '#6B7F9C',

                confirmButtonText: 'Ya, Hapus',

                cancelButtonText: 'Batal'

            }).then(function (result) {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });

});
</script>

@stack('scripts')

</body>
</html>
