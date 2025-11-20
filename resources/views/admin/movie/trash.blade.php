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
            <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h5>Data Film Terhapus</h5>
        <table class="table my-3 table-bordered">
            <tr>
                <th class="text-center">#</th>
                <th class="text-center">Poster</th>
                <th class="text-center">Judul Film</th>
                <th class="text-center">Aksi</th>
            </tr>
            @foreach ($movieTrash as $key => $movie)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $movie['poster']) }}" alt="poster film" width="120">
                    </td>
                    <td>{{ $movie->title }}</td>
                    <td class="d-flex justify-content-center gap-2">
                        <form action="{{ route('admin.movies.restore', $movie->id) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.movies.delete_permanent', $movie->id) }}" method="post">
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
