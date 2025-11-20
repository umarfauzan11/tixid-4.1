@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{route('staff.schedules.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            {{-- modal add button --}}
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Data</button>
        </div>
        <h3 class="my-3">Data Jadwal Tayang</h3>
        <table id="schedulesTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Bioskop</th>
                    <th>Film</th>
                    <th>Harga Tiket</th>
                    <th>Jam Tayang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
        {{-- modal --}}
        <div class="modal fade" id="modalAdd" tabindex="-1" role="dialog" aria-labelledby="modalAddLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalAddLabel">Tambah Data Jadwal</h5>
                        </button>
                    </div>
                    @if (Session::get('success'))
                        <div class="alert alert-success my-3">
                            {{ Session::get('success') }}
                        </div>
                    @endif
                    {{-- agar membungkus sampe modal footer ke button kirim --}}
                    <form method="post" action="{{ route('staff.schedules.store') }}">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="cinema_id" class="col-form-label">Bioskop :</label>
                                <select name="cinema_id" type="text" class="form-select"
                                    id="cinema_id @error('cinema_id') is-invalid
                                @enderror">
                                    <option disabled hidden selected>Pilih Bioskop</option>
                                    {{-- loop option sesuai data $cinemas --}}
                                    @foreach ($cinemas as $cinema)
                                        {{-- yang diambil id nya, yang dimunculin nama ny --}}
                                        <option value="{{ $cinema['id'] }}">{{ $cinema['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('cinema_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="movie_id" class="col-form-label">Film :</label>
                                <select name="movie_id" type="text" class="form-select"
                                    id="movie_id @error('movie_id') is-invalid
                                @enderror">
                                    <option disabled hidden selected>Pilih Bioskop</option>
                                    @foreach ($movies as $movie)
                                        <option value="{{ $movie['id'] }}">{{ $movie['title'] }}</option>
                                    @endforeach
                                </select>
                                @error('movie_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="price" class="col-form-label">Harga Tiket :</label>
                                <input name="price" type="number"
                                    class="form-control @error('price') is-invalid
                                @enderror"
                                    id="price">
                                @error('price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="hours" class="form-label">Jam Tayang :</label>
                                <br>
                                {{-- karena hours array, error validasi diambil dengan : --}}
                                {{-- $errors->has('hours.*'): Jika ada error, validasi ada err item hours --}}
                                @if ($errors->has('hours.*'))
                                    <br>
                                    {{-- $errors ->get() : diambil agar terkait --}}
                                    <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                                @endif
                                <input name="hours[]" type="time" class="form-control" id="hours">
                                {{-- tempat tambah jam --}}
                                <div id="additionalInput"> </div>
                                <span class="text-primary mt-2" style="cursor: pointer" onclick="addInput()">+ Tambah
                                    Jam</span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#schedulesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route("staff.schedules.datatables") }}',
                columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'cinema_name' },
                    { data: 'movie_title' },
                    { data: 'price', render: function(data) { return 'Rp. ' + data.toLocaleString('id-ID'); } },
                    { data: 'hours_display' },
                    { data: 'action', orderable: false, searchable: false }
                ]
            });
        });

        function addInput() {
            let content = `<input type="time" name="hours[]" class="form-control mt-2" />`;
            // tempat konten akan ditambahkan
            let wrap = document.querySelector('#additionalInput');
            // karna nanti akan selalu bertambah, agar yg sebelumnya tidak hilang gunakan : +=
            wrap.innerHTML += content;
        }
    </script>
    {{-- pengecekan php kalo ada eror validasi --}}
    @if ($errors->any())
        <script>
            // memunculkan modal dengan JS
            new bootstrap.Modal(modalAdd).show();
        </script>
    @endif
@endpush
