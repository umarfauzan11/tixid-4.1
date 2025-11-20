@extends('templates.app')

@section('content')
    <div class="container pt-5">
        <div class="w-75 d-block m-auto">
            {{-- Poster + Detail Film --}}
            <div style="width: 10rem; height: 15rem;">
                <img src="{{ asset('storage/' . $movie['poster']) }}" width="180" height="260" class="rounded"
                    alt="Poster {{ $movie['title'] }}">
            </div>
            <div class="ms-5 mt-4">
                <h5 class="fw-bold">{{ $movie['title'] }}</h5>
                <table class="table table-borderless table-sm">
                    <tr>
                        <td><b class="text-secondary">Genre</b></td>
                        <td class="ps-3">{{ $movie['genre'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Durasi</b></td>
                        <td class="ps-3">{{ $movie['duration'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Sutradara</b></td>
                        <td class="ps-3">{{ $movie['director'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Rating Usia</b></td>
                        <td class="ps-3">{{ $movie['age_rating'] }}</td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="justify-content-center d-flex flex-column align-items-center mt-4">
                @php
                    // request()->get('price') : mengambil request, mengambil href = "?"
                    if(request()->get('price')){
                        // digunakan untuk mengaktifkan tab jadwal jika ada sortir price
                        $activeTab = true;
                        // kalau sudah pernah sortit price dan tipe nya ASC, ubah jadi DESC
                        if(request()->get('price') == 'ASC'){
                            $typePrice = 'DESC';
                        } else {
                            // kalau sebelumnya bukan DESC, ubah jadi ASC
                            $typePrice = 'ASC';
                        }
                    } else {
                        $activeTab = false;
                        $typePrice = 'ASC';
                    }
                @endphp
            <ul class="nav nav-underline">
                <li class="nav-item">
                    <button class="nav-link {{$activeTab == false ? 'active' : '' }}" aria-current="page" data-bs-toggle="tab"
                        data-bs-target="#sinopsis-tab-pane">Sinopsis</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab == true ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#jadwal-tab-pane">Jadwal</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                {{-- kalau $activeTab nya false munculin tab sinopsi --}}
                <div class="tab-pane fade {{ $activeTab == false ? 'show active' : '' }}" id="sinopsis-tab-pane" role="tabpanel" aria-labelledby="home-tab"
                    tabindex="0">
                    <div class="mt-3 w-75 d-block mx-auto" style="text-align: justify">
                        {{ $movie['description'] }}
                    </div>
                </div>
                {{-- kalau $tabActivenya ture munculin jadwal --}}
                <div class="tab-pane fade {{ $activeTab == true ? 'show active' : '' }}" id="jadwal-tab-pane" role="tabpanel" aria-labelledby="profile-tab"
                    tabindex="0">
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle w-100" type="button" id="dropdownMenuButton"
                            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                            Sortir
                        </button>
                        <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
                            {{-- di href untuk mengirim data ke route GET. mengirim data price dengan isi ASC ke route ini --}}
                            <li><a class="dropdown-item" href="?price={{ $typePrice }}">Harga</a></li>
                            <li><a class="dropdown-item" href="#">Alfabet</a></li>
                        </ul>
                    </div>
                    {{-- ambil schedules dari relasi movie --}}
                    <div class="w-100 d-flex flex-column">
                        @foreach ($movie['schedules'] as $schedule)
                            <div class="w-100 p-2">
                                <div class="d-flex justify-content-between">
                                    <span><i class="fa-solid fa-building"></i>
                                        <b>{{ $schedule['cinema']['name'] }}</b></span>
                                    <span>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</span>
                                </div>
                                <small class="ms-1">{{ $schedule['cinema']['location'] }}</small>
                                <div class="d-flex flex-wrap">
                                    {{-- looping hours dari schedule --}}
                                    @foreach ($schedule['hours'] as $index => $hours)
                                    {{-- this : mengirimkan element html ke js untuk di manipulasi --}}
                                        <button class="btn btn-outline-secondary me-2"
                                        onclick="selectedHour('{{$schedule->id }}', '{{ $index }}', this)">{{ $hours }}</button>
                                    @endforeach
                                </div>
                            </div>
                            <hr>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="w-100 fixed-bottom bg-light text-center py-2" id="wrapBtn">
        {{-- javascript:void(0) : nonaktifin href --}}
        <a href="javascript:void(0)" id="btnTiket">BELI TIKET</a>
        {{-- yang diambil id schedule biar tau di bioskop mana dan jam id untuk jadwal jam nya --}}
    </div>
@endsection

@push('script')
    <script>
        let btnBefore = null;
        function selectedHour(scheduleId, hourId, element){
            // ada btnBefore (sebelumnya perna klik btn lain)
            if (btnBefore){
                // ubah warna btn yg di klik ke abu-abu lagi
                btnBefore.style.background = '';
                btnBefore.style.color = '';
                btnBefore.style.borderColor = '';
            }
            // ubah biru ke btn yang baru di klik
            element.style.background = '#112646';
            element.style.color = 'white';
            element.style.borderColor = '#112646';
            //  update btnBefore ke element baru
            btnBefore = element;

            let wrapBtn = document.querySelector("#wrapBtn");
            let btnTiket = document.querySelector("#btnTiket");
            // warna biru di tulisan beli tiket
            wrapBtn.style.background = '#112646';
            // hapus class bg-light
            wrapBtn.classList.remove('bg-light');
            // teks di href warna putih
            btnTiket.style.color = 'white';
            // mengarahkan ke route web.php
            let url = "{{ route('schedules.seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}".replace(":scheduleId", scheduleId).replace(":hourId", hourId);
            // replace -> mengganti ":" menjadi data asli dari var js (parameter fungsi). mengisi path dinamis di web.php
            // simpan url di href
            btnTiket.href = url;
        }
        // style untuk ngubah css nya

    </script>
@endpush
