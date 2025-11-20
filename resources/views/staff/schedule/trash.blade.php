@extends('templates.app')
@section('content')
    <div class="container mt-5">

        <h3 class="my-3">Data Jadwal Tayang</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Judul Film</th>
                <th>Aksi</th>
            </tr>
            @foreach ($scheduleTrash as $key => $schedule)
            <tr>
                <td>{{ $key + 1 }}</td>
                {{-- ambil detial data relasi dari with(): $item['namarealsi'] --}}
                <td>{{ $schedule['cinema']['name'] }}</td>
                <td>{{ $schedule['movie']['title'] }}</td>
                <td class="d-flex align-items-center">
                    <form action="{{route('staff.schedules.restore', $schedule->id)}}" method="post">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success ms-2">Kembalikan</button>
                    </form>
                    <form action="{{route('staff.schedules.delete_permanent', $schedule->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger ms-2">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
@endsection
