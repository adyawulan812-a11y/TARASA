@extends('backend.v_layouts.app')

@section('content')
    <!-- template -->
     
    <br>
    <h4 class="box-title">{{ $judul }}</h4>

    <div class="page-content fade-in-up">
        <div class="row">
            <div class="col-lg-12 col-xs-12">
                <div class="ibox">
                    <div class="card-content">
                        <div class="ibox-body">
                            <form action="/anggota/{{ $edit->id }}" method="POST">
                                @method('put')
                                @csrf

                                {{-- ID User --}}
                                <div class="form-group">
                                    <label>ID User</label>
                                    <select class="form-control @error('user_id') is-invalid @enderror" name="user_id" id="user">
                                        <option value="" selected>-- Pilih ID User --</option>
                                        @foreach ($user as $row)
                                            <option value="{{ $row->id }}" {{ $edit->user_id == $row->id ? 'selected' : '' }}>
                                                {{ $row->email }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Nama --}}
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text"
                                           class="form-control @error('nama') is-invalid @enderror"
                                           name="nama"
                                           id="nama"
                                           value="{{ old('nama', $edit->user->nama ?? '') }}"
                                           readonly>
                                    @error('nama')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- HP --}}
                                <div class="form-group">
                                    <label>HP</label>
                                    <input type="text"
                                           class="form-control @error('hp') is-invalid @enderror"
                                           name="hp"
                                           id="hp"
                                           value="{{ old('hp', $edit->user->hp ?? '') }}"
                                           readonly>
                                    @error('hp')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Gender --}}
                                <div class="form-group">
                                    <label>Gender</label>
                                    <select name="gander" class="form-control @error('gander') is-invalid @enderror">
                                        <option value="" {{ old('gander', $edit->gander) == '' ? 'selected' : '' }}>- Pilih gender -</option>
                                        <option value="L" {{ old('gander', $edit->gander) == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                                        <option value="P" {{ old('gander', $edit->gander) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('gander')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Tanggal Lahir --}}
                                <div class="form-group">
                                    <label>Tanggal Lahir</label>
                                    <input type="date"
                                           name="tgl_lahir"
                                           value="{{ old('tgl_lahir', $edit->tgl_lahir) }}"
                                           class="form-control @error('tgl_lahir') is-invalid @enderror"
                                           placeholder="Masukkan Tanggal Lahir">
                                    @error('tgl_lahir')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Alamat --}}
                                <div class="form-group">
                                    <label>Alamat</label>
                                    <input type="text"
                                           name="alamat"
                                           value="{{ old('alamat', $edit->alamat) }}"
                                           class="form-control @error('alamat') is-invalid @enderror"
                                           placeholder="Masukkan Alamat Lengkap">
                                    @error('alamat')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Kode Pos --}}
                                <div class="form-group">
                                    <label>Kode Pos</label>
                                    <input type="text"
                                           name="kode_pos"
                                           value="{{ old('kode_pos', $edit->kode_pos) }}"
                                           class="form-control @error('kode_pos') is-invalid @enderror"
                                           placeholder="Masukkan Kode Pos">
                                    @error('kode_pos')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                <br>
                                <button type="submit" class="btn btn-primary btn-sm waves-effect waves-light">Perbaharui</button>
                                <a href="{{ route('anggota.index') }}" class="btn btn-secondary btn-sm waves-effect waves-light">
                                    Kembali
                                </a>
                            </form>
                        </div>
                        <!-- /.ibox-body -->
                    </div>
                    <!-- /.card-content -->
                </div>
                <!-- /.ibox -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.page-content -->

    <script>
        document.getElementById('user').addEventListener('change', function() {
            var userId = this.value;
            if (userId) {
                fetch(`/get-user/${userId}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('nama').value = data.nama;
                        document.getElementById('hp').value = data.hp;
                    });
            } else {
                document.getElementById('nama').value = '';
                document.getElementById('hp').value = '';
            }
        });
    </script>
    <!-- end template -->
@endsection
