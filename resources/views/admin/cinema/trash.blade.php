@extends('templates.app')

@section('content')
@if (Session::get('success'))
    <div class="alert alert-success fade show alert-top-right" role="alert">
        {{ Session::get('success') }}
    </div>
@endif
@if (Session::get('error'))
    <div class="alert alert-danger fade show alert-top-right" role="alert">
        {{ Session::get('error') }}
    </div>
@endif
    <div class="container mt-3">
        <div class="d-flex justify-content-end mb-3 mt-4">
            <a href="{{ route('admin.cinemas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h5>Data Bioskop Terhapus</h5>
        <table class="table my-3 table-bordered">
            <tr>
                <th class="text-center">#</th>
                <th class="text-center">Nama Bioskop</th>
                <th class="text-center">Lokasi</th>
                <th class="text-center">Aksi</th>
            </tr>
            @foreach ($cinemaTrash as $key => $cinema)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $cinema->name }}</td>
                    <td>{{ $cinema->location }}</td>
                    <td class="d-flex justify-content-center gap-2">
                        <form action="{{ route('admin.cinemas.restore', $cinema->id) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.cinemas.delete_permanent', $cinema->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini secara permanen?')">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
