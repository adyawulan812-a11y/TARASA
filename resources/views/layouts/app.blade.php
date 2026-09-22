<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'TARASA - Tarub Akses Nasabah')
    </title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap -->
    <link
        rel="stylesheet"
        href="{{ asset('backend/css/bootstrap.css') }}">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="{{ asset('backend/vendors/bootstrap-icons/bootstrap-icons.css') }}">

    <!-- Iconly -->
    <link
        rel="stylesheet"
        href="{{ asset('backend/vendors/iconly/bold.css') }}">

    <!-- Perfect Scrollbar -->
    <link
        rel="stylesheet"
        href="{{ asset('backend/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">

    <!-- Simple Datatables -->
    <link
        rel="stylesheet"
        href="{{ asset('backend/vendors/simple-datatables/style.css') }}">

    <!-- Main CSS -->
    <link
        rel="stylesheet"
        href="{{ asset('backend/css/app.css') }}">

    @stack('styles')
</head>


<body>

<div id="app">


    {{-- =====================================================
        SIDEBAR
    ====================================================== --}}

    <div id="sidebar" class="active">

        <div class="sidebar-wrapper active">


            {{-- SIDEBAR HEADER --}}
            <div class="sidebar-header">

                <div class="d-flex justify-content-between align-items-center">

                    <div class="logo">

                        <a href="{{ route('admin.dashboard') }}">

                            {{-- Kalau logo TARASA sudah ada --}}
                            <img
                                src="{{ asset('assets/img/LOGO.jfif') }}"
                                alt="Logo TARASA"
                                style="
                                    width: 150px;
                                    height: auto;
                                    object-fit: contain;
                                "
                            >

                        </a>

                    </div>


                    {{-- Tombol close mobile --}}
                    <div class="toggler">

                        <a href="#"
                           class="sidebar-hide d-xl-none d-block">

                            <i class="bi bi-x bi-middle"></i>

                        </a>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                SIDEBAR MENU
            ====================================================== --}}

            <div class="sidebar-menu">

                <ul class="menu">


                    {{-- TITLE --}}
                    <li class="sidebar-title">
                        TARASA
                    </li>


                    {{-- DASHBOARD --}}
                    <li class="sidebar-item">

                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="sidebar-link"
                        >

                            <i class="bi bi-grid-fill"></i>

                            <span>
                                Dashboard
                            </span>

                        </a>

                    </li>


                    {{-- DATA NASABAH --}}
                    <li class="sidebar-item">

                        <a
                            href="{{ route('admin.nasabah.index') }}"
                            class="sidebar-link"
                        >

                            <i class="bi bi-people-fill"></i>

                            <span>
                                Data Nasabah
                            </span>

                        </a>

                    </li>

                     {{-- DATA KELOMPOK --}}
                    <li class="sidebar-item">

                        <a
                            href="{{ route('admin.kelompok.index') }}"
                            class="sidebar-link"
                        >

                            <i class="bi bi-people-fill"></i>

                            <span>
                                Data Kelompok
                            </span>

                        </a>

                    </li>


                    {{-- PENGAJUAN --}}
                    <li class="sidebar-item">

                        <a
                            href="{{ route('admin.pengajuan.index') }}"
                            class="sidebar-link"
                        >

                            <i class="bi bi-file-earmark-text-fill"></i>

                            <span>
                                Pengajuan
                            </span>

                        </a>

                    </li>


                    {{-- PENCAIRAN --}}
                    <li class="sidebar-item">

                        <a href="{{ route('admin.pencairan.index') }}"
                           class="sidebar-link">

                            <i class="bi bi-cash-stack"></i>

                            <span>
                                Pencairan
                            </span>

                        </a>

                    </li>


                    {{-- ANGUSRAN --}}
                    {{-- <li class="sidebar-item">

                        <a href="{{ route('angsuran.index', $pencairan->id) }}"
                           class="sidebar-link">

                            <i class="bi bi-wallet2"></i>

                            <span>
                                Angsuran
                            </span>

                        </a>

                    </li> --}}


                    {{-- RIWAYAT TAHUNAN --}}
                    {{-- <li class="sidebar-item">

                        <a href="{{ route('admin.riwayat.index') }}"
                           class="sidebar-link">

                            <i class="bi bi-clock-history"></i>

                            <span>
                                Riwayat Tahunan
                            </span>

                        </a>

                    </li> --}}


                    {{-- LAPORAN --}}
                    <li class="sidebar-item">

                        <a href="{{ route('admin.laporan.index') }}"
                           class="sidebar-link">

                            <i class="bi bi-file-earmark-bar-graph-fill"></i>

                            <span>
                                Laporan
                            </span>

                        </a>

                    </li>


                    {{-- =================================================
                        KELOLA USER
                        HANYA ADMIN
                    ================================================== --}}

                   @auth

                        @if(Auth::user()->role === 'admin')

                            <li class="sidebar-item">

                                <a href="{{ route('admin.user.index') }}"
                                class="sidebar-link">

                                    <i class="bi bi-people-fill"></i>

                                    <span>
                                        Kelola User
                                    </span>

                                </a>

                            </li>

                        @endif

                    @endauth


                    {{-- =================================================
                        LOGOUT
                    ================================================== --}}

                    {{-- <li class="sidebar-item mt-4">

                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="sidebar-link border-0 bg-transparent w-100 text-start"
                            >

                                <i class="bi bi-box-arrow-right text-danger"></i>

                                <span class="text-danger">
                                    Keluar
                                </span>

                            </button>

                        </form>

                    </li>


                </ul>

            </div> --}}


            {{-- SIDEBAR TOGGLER --}}

            <button
                class="sidebar-toggler btn x"
                type="button"
            >

                <i data-feather="x"></i>

            </button>


        </div>

    </div>


    {{-- =====================================================
        MAIN
    ====================================================== --}}

    <div id="main">


        {{-- =================================================
            HEADER
        ================================================== --}}

        <header class="mb-3">


            <div class="d-flex justify-content-between align-items-center">


                {{-- BURGER MOBILE --}}

                <a
                    href="#"
                    class="burger-btn d-block d-xl-none"
                >

                    <i class="bi bi-justify fs-3"></i>

                </a>


                {{-- USER --}}
                @auth

                <div class="dropdown ms-auto">


                    <a
                        href="#"
                        class="d-flex align-items-center text-decoration-none dropdown-toggle"
                        id="dropdownUser"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >


                        {{-- FOTO USER --}}

                        @if(Auth::user()->photo)

                            <img
                                src="{{ asset(Auth::user()->photo) }}"
                                alt="User"
                                class="rounded-circle"
                                style="
                                    width: 40px;
                                    height: 40px;
                                    object-fit: cover;
                                "
                            >

                        @else

                            <img
                                src="{{ asset('assets/img/LOGO.jfif') }}"
                                alt="User"
                                class="rounded-circle"
                                style="
                                    width: 60px;
                                    height: 60px;
                                    object-fit: cover;
                                "
                            >

                        @endif


                    </a>


                    {{-- DROPDOWN USER --}}

                    <ul
                        class="dropdown-menu dropdown-menu-end shadow"
                        aria-labelledby="dropdownUser"
                    >


                        {{-- INFORMASI USER --}}

                        <li>

                            <div class="dropdown-item">

                                <div class="fw-bold">

                                    {{ Auth::user()->name }}

                                </div>

                                <small class="text-muted">

                                    {{ ucfirst(Auth::user()->role ?? 'User') }}

                                </small>

                            </div>

                        </li>


                        <li>
                            <hr class="dropdown-divider">
                        </li>


                        {{-- PROFILE --}}

                        @if(Route::has('profile'))

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="{{ route('admin.profile.index') }}"
                                >

                                    <i class="bi bi-person me-2"></i>

                                    Profil Saya

                                </a>

                            </li>

                        @endif


                        {{-- LOGOUT --}}

                        <li>

                            <form
                                method="POST"
                                action="{{ route('logout') }}"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="dropdown-item text-danger"
                                >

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


        {{-- =================================================
            PAGE CONTENT
        ================================================== --}}

        <div class="page-content">

            @if(session('success'))

                <div
                    class="alert alert-success alert-dismissible fade show"
                    role="alert"
                >

                    <i class="bi bi-check-circle me-2"></i>

                    {{ session('success') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            @endif


            @if(session('error'))

                <div
                    class="alert alert-danger alert-dismissible fade show"
                    role="alert"
                >

                    <i class="bi bi-exclamation-circle me-2"></i>

                    {{ session('error') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            @endif


            {{-- VALIDATION ERROR --}}

            @if($errors->any())

                <div class="alert alert-danger">

                    <strong>
                        Terdapat kesalahan:
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- ISI HALAMAN --}}

            @yield('content')


        </div>


        {{-- =================================================
            FOOTER
        ================================================== --}}

        <footer>

            <div class="footer clearfix mb-0 text-muted">


                <div class="float-start">

                    <p>
                        2026 &copy; TARASA
                    </p>

                </div>


                <div class="float-end">

                    <p>
                        Tarub Akses Nasabah
                    </p>

                </div>


            </div>

        </footer>


    </div>

</div>


{{-- =====================================================
    JAVASCRIPT
====================================================== --}}

<script
    src="{{ asset('backend/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}">
</script>


<script
    src="{{ asset('backend/js/bootstrap.bundle.min.js') }}">
</script>


{{-- ApexCharts --}}

<script
    src="{{ asset('backend/vendors/apexcharts/apexcharts.js') }}">
</script>


{{-- Main JS --}}

<script
    src="{{ asset('backend/js/main.js') }}">
</script>


{{-- SweetAlert --}}

<script
    src="{{ asset('backend/vendors/sweetalert2/sweetalert2.all.min.js') }}">
</script>


{{-- Simple Datatables --}}

<script
    src="{{ asset('backend/vendors/simple-datatables/simple-datatables.js') }}">
</script>


{{-- =====================================================
    DATATABLE
====================================================== --}}

<script>

document.addEventListener(
    "DOMContentLoaded",
    function () {


        const tables = [

            "#tableUser",

            "#tableNasabah",

            "#tablePengajuan",

            "#tablePencairan",

            "#tablePengembalian",

            "#tableRiwayat",

            "#tableLaporan"

        ];


        tables.forEach(function (selector) {


            const table =
                document.querySelector(selector);


            if (table) {


                    new simpleDatatables.DataTable(
                selector,
                {
                    searchable: false,

                    perPage: 10,

                    perPageSelect: [
                        5,
                        10,
                        20,
                        50
                    ],

                    labels: {
                        placeholder: "Cari...",
                        perPage: "{select} data per halaman",
                        noRows: "Data tidak ditemukan",
                        info: "Menampilkan {start} sampai {end} dari {rows} data"
                    }
                }
            );


            }


        });


    }

);

</script>


{{-- =====================================================
    SWEETALERT SUCCESS
====================================================== --}}

@if(session('success'))

<script>

Swal.fire({

    icon: 'success',

    title: 'Berhasil!',

    text: @json(session('success')),

    confirmButtonText: 'OK',

    confirmButtonColor: '#2290b2'

});

</script>

@endif


{{-- =====================================================
    KONFIRMASI HAPUS
====================================================== --}}

<script>

document.addEventListener(
    "DOMContentLoaded",
    function () {


        document
            .querySelectorAll('.show_confirm')
            .forEach(function (button) {


                button.addEventListener(
                    'click',
                    function (event) {


                        event.preventDefault();


                        const form =
                            this.closest('form');


                        const nama =
                            this.dataset.konfDelete ||
                            'data ini';


                        Swal.fire({

                            title:
                                'Konfirmasi Hapus Data?',

                            html:
                                'Data <strong>' +
                                nama +
                                '</strong> akan dihapus dan tidak dapat dikembalikan!',

                            icon: 'warning',

                            showCancelButton: true,

                            confirmButtonColor:
                                '#3085d6',

                            cancelButtonColor:
                                '#d33',

                            confirmButtonText:
                                'Ya, Hapus',

                            cancelButtonText:
                                'Batal'

                        }).then(
                            function (result) {


                                if (
                                    result.isConfirmed
                                ) {

                                    form.submit();

                                }


                            }
                        );


                    }
                );


            });


    }

);

</script>


@stack('scripts')


</body>

</html>
@stack('styles')

<style>
    /* DataTables bagian atas */
    .dataTable-top {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        width: 100% !important;
    }

    /* Dropdown jumlah data */
    .dataTable-dropdown {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin: 0 !important;
    }

    /* Supaya "data per halaman" tidak turun */
    .dataTable-dropdown label {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin: 0 !important;
        white-space: nowrap !important;
    }

    /* Ukuran dropdown */
    .dataTable-selector {
        width: 115px !important;
        min-width: 115px !important;
        margin: 0 !important;
    }

    /* Pastikan kotak search tidak muncul */
    .dataTable-search {
        display: none !important;
    }
</style>