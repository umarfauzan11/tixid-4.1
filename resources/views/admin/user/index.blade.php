@extends('templates.app')

@section('content')
@if (Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show alert-top-right" role="alert">
        {{ Session::get('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if (Session::get('error'))
    <div class="alert alert-danger alert-dismissible fade show alert-top-right" role="alert">
        {{ Session::get('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
    <div class="container mt-3">
        <div class="d-flex justify-content-end mb-3 mt-4">
            <a href="{{ route('admin.users.export')}}" class="btn btn-secondary me-2">Eksport (.xlsx)</a>
            <a href="{{ route('admin.users.trash')}}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-success">Tambah Staff</a>
        </div>
        <h5>Data Pengguna</h5>
        <table class="table my-3 table-bordered" id="usersTable">
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Nama</th>
                <th class="text-center">Email</th>
                <th class="text-center">Role</th>
                <th class="text-center">Aksi</th>
            </tr>
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function(){
            $('#usersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.users.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { data: 'role_badge', name: 'role_badge', orderable: false, searchable: false },
                    { data: 'action', name: 'action'},
                ]
            });
        });
    </script>
@endpush
