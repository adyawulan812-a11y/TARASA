@extends('backend.v_layouts.app')

@section('content')
    <!-- template -->
    <div class="col-xs-12">
        <div class="box-content">
            <h4 class="box-title"><br> {{ $judul }} <br> </h4>

            <div class="page-content fade-in-up">
                <div class="ibox">
                    <div class="ibox-head">
                        <div class="box-content">
                            <a href="{{ url('/anggota/create') }}">
                                <button type="button" class="btn btn-icon btn-icon-left btn-info btn-xs waves-effect waves-light">
                                    <i class="fa fa-plus"></i> Tambah
                                </button>
                            </a>
                        </div>
                    </div>

                    <div class="ibox-body">
                        <table class="table table-striped table-bordered table-hover" id="example-table" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Alamat</th>
                                    <th>HP</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($index as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->user->nama }}</td>
                                        <td>{{ $row->user->email }}</td>
                                        <td>{{ $row->alamat }}</td>
                                        <td>{{ $row->user->hp }}</td>
                                        <td>
                                            <a href="#" title="Detail Data">
                                                <span class="label label-primary">
                                                    <i class="fa fa-eye"></i> Detail
                                                </span>
                                            </a>

                                            <a href="{{ url('/anggota/' . $row->id . '/edit') }}" title="Ubah Data">
                                                <span class="label label-warning">
                                                    <i class="fa fa-edit"></i> Ubah
                                                </span>
                                            </a>

                                            <form method="POST" action="{{ route('anggota.destroy', $row->id) }}" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="label label-danger btn-sm show_confirm"
                                                    data-toggle="tooltip" title="Hapus" data-konf-delete="{{ $row->nama }}">
                                                    <i class="fa fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.ibox-body -->
                </div>
                <!-- /.ibox -->
            </div>
            <!-- /.page-content -->
        </div>
        <!-- /.box-content -->
    </div>
    <!-- /.col-xs-12 -->
    <!-- end template -->
@endsection
