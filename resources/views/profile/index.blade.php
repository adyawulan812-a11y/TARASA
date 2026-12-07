@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<div class="page-heading">

    {{-- HEADER --}}
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6">
                <h3>Profil Saya</h3>
                <p class="text-subtitle text-muted">
                    Kelola informasi profil akun Anda
                </p>
            </div>
        </div>
    </div>


    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif


    {{-- ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <section class="section">

        <div class="row">

            {{-- ========================================= --}}
            {{-- FOTO PROFIL --}}
            {{-- ========================================= --}}
            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center">

                        @if(Auth::user()->photo)

                            <img
                                src="{{ asset(Auth::user()->photo) }}"
                                alt="Foto Profil"
                                class="rounded-circle mb-3"
                                style="
                                    width: 150px;
                                    height: 150px;
                                    object-fit: cover;
                                "
                            >

                        @else

                            <img
                                src="{{ asset('assets/img/HEE.jfif') }}"
                                alt="Foto Profil"
                                class="rounded-circle mb-3"
                                style="
                                    width: 150px;
                                    height: 150px;
                                    object-fit: cover;
                                "
                            >

                        @endif

                        <h5 class="mb-1">
                            {{ Auth::user()->name }}
                        </h5>

                        <p class="text-muted mb-0">
                            {{ ucfirst(Auth::user()->role ?? 'User') }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- ========================================= --}}
            {{-- FORM EDIT PROFIL --}}
            {{-- ========================================= --}}
            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">
                            Edit Profil
                        </h4>
                    </div>


                    <div class="card-body">

                        <form
                            action="{{ route('admin.profile.update') }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            @csrf
                            @method('PUT')


                            {{-- ========================================= --}}
                            {{-- NAMA --}}
                            {{-- ========================================= --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Nama
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name', Auth::user()->name) }}"
                                    required
                                >

                            </div>


                            {{-- ========================================= --}}
                            {{-- EMAIL --}}
                            {{-- ========================================= --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    class="form-control"
                                    value="{{ Auth::user()->email }}"
                                    readonly
                                >

                                <small class="text-muted">
                                    Email tidak dapat diubah.
                                </small>

                            </div>


                            {{-- ========================================= --}}
                            {{-- ROLE --}}
                            {{-- ========================================= --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Role
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ ucfirst(Auth::user()->role ?? 'User') }}"
                                    readonly
                                >

                            </div>


                            {{-- ========================================= --}}
                            {{-- FOTO PROFIL --}}
                            {{-- ========================================= --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Foto Profil
                                </label>

                                <input
                                    type="file"
                                    name="photo"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png"
                                >

                                <small class="text-muted">
                                    Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                                </small>

                            </div>


                            <hr class="my-4">


                            {{-- ========================================= --}}
                            {{-- UBAH KATA SANDI --}}
                            {{-- ========================================= --}}
                            <h6 class="mb-3">
                                Ubah Kata Sandi
                            </h6>


                            {{-- KATA SANDI LAMA --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Kata Sandi Lama
                                </label>

                                <input
                                    type="password"
                                    name="current_password"
                                    class="form-control"
                                    placeholder="Masukkan kata sandi lama"
                                >

                            </div>


                            {{-- KATA SANDI BARU --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Kata Sandi Baru
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Masukkan kata sandi baru"
                                >

                            </div>


                            {{-- KONFIRMASI KATA SANDI --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Konfirmasi Kata Sandi Baru
                                </label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Ulangi kata sandi baru"
                                >

                            </div>


                            {{-- ========================================= --}}
                            {{-- BUTTON --}}
                            {{-- ========================================= --}}
                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                >
                                    <i class="bi bi-save me-1"></i>
                                    Simpan Perubahan
                                </button>

                                <a
                                    href="{{ route('admin.dashboard') }}"
                                    class="btn btn-light"
                                >
                                    Kembali
                                </a>

                            </div>


                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection