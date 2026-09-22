@extends('layouts.app')

@section('title', 'Tambah Pengajuan')

@section('content')

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-6">
                <h3>Tambah Pengajuan</h3>
                <p class="text-subtitle text-muted">
                    Tambahkan data pengajuan nasabah
                </p>
            </div>

        </div>

    </div>


    <section class="section">

        <div class="card">

            <div class="card-header">
                <h4 class="card-title">
                    <i class="bi bi-plus-circle me-2"></i>
                    Form Pengajuan
                </h4>
            </div>


            <div class="card-body">

                @if($errors->any())

                    <div class="alert alert-danger">

                        <strong>
                            Data belum dapat disimpan.
                        </strong>

                        <ul class="mb-0 mt-2">

                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

                @endif


                <form action="{{ route('admin.pengajuan.store') }}"
                      method="POST">

                    @csrf


                    <div class="row">
                        
                    {{-- NASABAH --}}
                    <div class="col-md-6 mb-3">

                        <label for="nasabah_search" class="form-label">
                            Nasabah
                            <span class="text-danger">*</span>
                        </label>

                        <div class="position-relative">

                            {{-- Kotak pencarian --}}
                            <input type="text"
                                id="nasabah_search"
                                class="form-control"
                                placeholder="Ketik nama atau nomor nasabah..."
                                autocomplete="off"
                                value="{{ old('nasabah_id') ? optional($nasabah->firstWhere('id', old('nasabah_id')))->nama : '' }}">

                            {{-- ID nasabah yang sebenarnya dikirim ke controller --}}
                            <input type="hidden"
                                name="nasabah_id"
                                id="nasabah_id"
                                value="{{ old('nasabah_id') }}">

                            {{-- Hasil pencarian --}}
                            <div id="nasabah_results"
                                class="list-group position-absolute w-100 shadow-sm"
                                style="z-index: 1050; max-height: 250px; overflow-y: auto; display: none;">
                            </div>

                        </div>

                        @error('nasabah_id')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                        {{-- NOMOR PENGAJUAN --}}
                        <div class="col-md-6 mb-3">

                            <label for="nomor_pengajuan"
                                   class="form-label">

                                Nomor Pengajuan
                                <span class="text-danger">*</span>

                            </label>


                            <input type="text"
                                   name="nomor_pengajuan"
                                   id="nomor_pengajuan"
                                   class="form-control"
                                   value="{{ old('nomor_pengajuan') }}"
                                   placeholder="Contoh: PGL-2026-001"
                                   required>

                        </div>


                        {{-- TANGGAL --}}
                        <div class="col-md-6 mb-3">

                            <label for="tanggal_pengajuan"
                                   class="form-label">

                                Tanggal Pengajuan
                                <span class="text-danger">*</span>

                            </label>


                            <input type="date"
                                   name="tanggal_pengajuan"
                                   id="tanggal_pengajuan"
                                   class="form-control"
                                   value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}"
                                   required>

                        </div>


                        {{-- JUMLAH --}}
                        <div class="col-md-6 mb-3">

                            <label for="jumlah_pengajuan"
                                   class="form-label">

                                Jumlah Pengajuan
                                <span class="text-danger">*</span>

                            </label>


                            <div class="input-group">

                                <span class="input-group-text">
                                    Rp
                                </span>

                                <input type="number"
                                       name="jumlah_pengajuan"
                                       id="jumlah_pengajuan"
                                       class="form-control"
                                       value="{{ old('jumlah_pengajuan') }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="0"
                                       required>

                            </div>

                        </div>


                        {{-- TUJUAN --}}
                        <div class="col-md-12 mb-3">

                            <label for="tujuan"
                                   class="form-label">

                                Tujuan Pengajuan

                            </label>


                            <textarea name="tujuan"
                                      id="tujuan"
                                      rows="3"
                                      class="form-control"
                                      placeholder="Contoh: Modal usaha, kebutuhan pertanian, perdagangan, dan lain-lain">{{ old('tujuan') }}</textarea>

                        </div>


                        {{-- STATUS --}}
                        <div class="col-md-6 mb-3">

                            <label for="status"
                                   class="form-label">

                                Status

                            </label>


                            <select name="status"
                                    id="status"
                                    class="form-select">

                                <option value="Diajukan"
                                    {{ old('status', 'Diajukan') == 'Diajukan' ? 'selected' : '' }}>

                                    Diajukan

                                </option>

                                {{-- <option value="Diproses"
                                    {{ old('status') == 'Diproses' ? 'selected' : '' }}>

                                    Diproses

                                </option> --}}

                                <option value="Disetujui"
                                    {{ old('status') == 'Disetujui' ? 'selected' : '' }}>

                                    Disetujui

                                </option>

                                <option value="Ditolak"
                                    {{ old('status') == 'Ditolak' ? 'selected' : '' }}>

                                    Ditolak

                                </option>

                                {{-- <option value="Dicairkan"
                                    {{ old('status') == 'Dicairkan' ? 'selected' : '' }}>

                                    Dicairkan

                                </option> --}}

                            </select>

                        </div>


                        {{-- KETERANGAN --}}
                        <div class="col-md-12 mb-3">

                            <label for="keterangan"
                                   class="form-label">

                                Keterangan

                            </label>


                            <textarea name="keterangan"
                                      id="keterangan"
                                      rows="3"
                                      class="form-control"
                                      placeholder="Tambahkan keterangan jika diperlukan">{{ old('keterangan') }}</textarea>

                        </div>

                    </div>


                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <a href="{{ route('admin.pengajuan.index') }}"
                           class="btn btn-secondary">

                            <i class="bi bi-arrow-left me-1"></i>
                            Batal

                        </a>


                        <button type="submit"
                                class="btn btn-primary">

                            <i class="bi bi-save me-1"></i>
                            Simpan Pengajuan

                        </button>

                    </div>


                </form>

            </div>

        </div>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('nasabah_search');
    const hiddenInput = document.getElementById('nasabah_id');
    const resultsBox = document.getElementById('nasabah_results');

    const nasabahData = [
        @foreach($nasabah as $item)
        {
            id: "{{ $item->id }}",
            no_nasabah: "{{ $item->no_nasabah }}",
            nama: @json($item->nama)
        },
        @endforeach
    ];

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();

        resultsBox.innerHTML = '';

        if (keyword.length === 0) {
            resultsBox.style.display = 'none';
            hiddenInput.value = '';
            return;
        }

        const hasil = nasabahData.filter(function (item) {

            return item.nama.toLowerCase().includes(keyword)
                || item.no_nasabah.toLowerCase().includes(keyword);

        });

        if (hasil.length === 0) {

            resultsBox.innerHTML = `
                <div class="list-group-item text-muted">
                    Nasabah tidak ditemukan
                </div>
            `;

            resultsBox.style.display = 'block';

            return;
        }

        hasil.forEach(function (item) {

            const option = document.createElement('button');

            option.type = 'button';
            option.className = 'list-group-item list-group-item-action';

            option.innerHTML = `
                <strong>${item.no_nasabah}</strong>
                - ${item.nama}
            `;

            option.addEventListener('click', function () {

                searchInput.value =
                    item.no_nasabah + ' - ' + item.nama;

                hiddenInput.value = item.id;

                resultsBox.style.display = 'none';

            });

            resultsBox.appendChild(option);

        });

        resultsBox.style.display = 'block';

    });


    // Tutup hasil pencarian kalau klik di luar
    document.addEventListener('click', function (event) {

        if (!searchInput.contains(event.target) &&
            !resultsBox.contains(event.target)) {

            resultsBox.style.display = 'none';

        }

    });

});
</script>

@endsection