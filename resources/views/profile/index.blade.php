@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<div class="page-heading">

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


    {{-- NOTIFIKASI --}}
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

            {{-- FOTO PROFIL --}}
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

                        <p class="text-muted">
                            {{ ucfirst(Auth::user()->role ?? 'User') }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- FORM PROFIL --}}
            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">
                            Edit Profil
                        </h4>
                    </div>


                    <div class="card-body">

                        <form
                            action="{{ route('profile.update') }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            @csrf
                            @method('PUT')


                            {{-- NAMA --}}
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


                            {{-- EMAIL --}}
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


                            {{-- ROLE --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Role
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ ucfirst(Auth::user()->role) }}"
                                    readonly
                                >

                            </div>


                            {{-- FOTO --}}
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


                            {{-- BUTTON --}}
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