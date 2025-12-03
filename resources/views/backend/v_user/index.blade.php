@extends('backend.v_layouts.app')

@section('content')
<div class="page-heading">
    <h3>{{ $judul ?? 'Dashboard' }}</h3>
    <div class="alert alert-primary mt-3">
        <h4>Selamat Datang, {{ Auth::user()->nama }}</h4>
        ...
    </div>
</div>
@endsection
A@extends('backend.v_layouts.app')

@section('content')

<div class="page-heading">
    <h3>{{ $judul }}</h3>
</div>

<section class="section">
    <div class="card">
        <div class="card-header">
            Data User
        </div>

        <div class="card-body">
            <table class="table table-striped" id="table-user">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('assets/vendors/simple-datatables/simple-datatables.js') }}"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    fetch("{{ route('admin.user.data') }}")
        .then(response => response.json())
        .then(data => {
            let rows = [];

            data.forEach((user, index) => {
                rows.push([
                    index + 1,
                    user.nama,
                    user.email,
                    user.role == 1 ? 'Super Admin' : 'Admin',
                    user.status == 1 ? 'Aktif' : 'NonAktif'
                ]);
            });

            new simpleDatatables.DataTable("#table-user", {
                data: {
                    headings: ["No", "Nama", "Email", "Role", "Status"],
                    data: rows
                }
            });
        });

});
</script>
@endpush
