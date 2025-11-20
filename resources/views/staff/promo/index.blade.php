@extends('templates.app')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show alert-top-right" role="alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="container mt-3">
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif
        <div class="d-flex justify-content-end mb-3 mt-4">
            <a href="{{ route('staff.promos.export')}}" class="btn btn-secondary me-2">Eksport data (.xlsx)</a>
            <a href="{{ route('staff.promos.trash')}}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5>Data Promo</h5>
        <table class="table my-3 table-bordered" id="promosTable">
            <tr>
                <th>#</th>
                <th class="text-center">Kode Promo</th>
                <th class="text-center">Diskon</th>
                <th class="text-center">Tipe</th>
                <th class="text-center">Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function(){
            $('#promosTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('staff.promos.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'promo_code_badge', name: 'promo_code_badge', orderable: false, searchable: false },
                    { data: 'discount_display', name: 'discount_display' },
                    { data: 'type', name: 'type' },
                    { data: 'actived_badge', name: 'actived_badge', orderable: false, searchable: false },
                    { data: 'action', name: 'action'},
                ]
            });
        });
    </script>
@endpush
