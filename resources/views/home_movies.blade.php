@extends('templates.app')

@section('content')
    <div class="container my-5">
        <form action="" method="GET">
            {{-- method nya pake GET karena funsinya memunculkan data, maka actionnya kosong untuk diarahkan ke proses yang sama (tetap di sini) --}}
            @csrf
            <div class="row">
                <div class="col-10">
                    <input type="text" name="search_movie" placeholder="Cari Judul Movie" class="form-control">
                </div>
                <div class="col-2">
                    <button class="btn btn-primary">Cari</button>
                </div>
            </div>
        </form>
    </div>
    <div class="mt-3 d-flex justify-content-center gap-3">
        @foreach ($movies as $movie)
            <div class="card shadow-sm" style="width: 15rem;">
                <img src="{{ asset('storage/' . $movie->poster) }}" class="card-img-top" alt="{{ $movie->title }}"
                    style="width: 100%; height: 350px; object-fit: cover; border-top-left-radius: .5rem; border-top-right-radius: .5rem;" />
                <div class="card-body" style="padding: 0 !important">
                    <p class="card-text text-center bg-primary py-2 ">
                        <a href="{{ route('schedules.detail', $movie->id) }}" class="text-warning">Beli Ticket</a>
                    </p>
                </div>
            </div>
        @endforeach
    </div>
@endsection
