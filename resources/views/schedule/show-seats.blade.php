@extends('templates.app')

@section('content')
    <div class="container card my-5 p-5" style="margin-bottom: 10% !important">
        <div class="card-body">
            <b>{{ $schedule['cinema']['name'] }}</b>
            {{-- now() : ambil tgl hari ini, format D(date) F(month) Y(year) --}}
            <br>
            <b>{{ now()->format('d F, Y') }} || {{ $hour }}</b>
        </div>
        <div class="alert my-2 alert-secondary">
            <i class="fa-solid fa-info text-danger me-3"></i>Anak berusia 2 tahun keatas wajib membeli tiket
        </div>
        <div class="d-flex justify-content-center">
            <div class="row w-50">
                <div class="col-4">
                    <div style="width: 20px; height: 20px; background: #112646;"></div>Kursi tersedia
                </div>
                <div class="col-4">
                    <div style="width: 20px; height: 20px; background: #eaeaea;"></div>Kursi terjual
                </div>
                <div class="col-4">
                    <div style="width: 20px; height: 20px; background: blue;"></div>kursi dipilih
                </div>
            </div>
        </div>

            @php
                // membuat data a-h
                $row = range('A', 'H');
                // membuat data 1-18
                $col = range(1, 18);
                @endphp
                {{-- looping baris A-H --}}
            @foreach ($row as $baris)
                <div class="d-flex justify-content-center">
                    {{-- looping angka kursi --}}
                    @foreach ($col as $nomorkursi)
                        {{-- Jika nomor kursi 7, kasi space kosong untuk jalan kursi --}}
                        @if ($nomorkursi ==  7)
                        <div style="width: 55px"></div>
                        @endif
                        <div style="background: #112646; color: white; text-align: center;
                                    padding-top: 10px; width: 45px; height: 45px; border-radius: 10px; margin: 10px 3px; cursor: pointer;"
                             onclick="selectedSeats('{{ $schedule->price }}', '{{ $baris }}', '{{ $nomorkursi }}', this)">
                            {{ $baris }}-{{ $nomorkursi }}
                        </div>
                        @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <div class="fixed-bottom w-100 bg-light text-center pt-4">
        <b class="text-center">Layar Bioskop</b>
        <div class="row mt-4" style="border: 1px solid #eaeaea;">
            <div class="col-6 p-4 text-center" style="border: 1px solid #eaeaea">
                <h5>Total Harga</h5>
                <h5 id="totalPrice">Rp. -</h5>
            </div>
            <div class="col-6 p-4 text-center" style="border: 1px solid #eaeaea">
                <h5>Tempat Duduk</h5>
                <h5 id="seats">Belum dipilih</h5>
            </div>
        </div>
        {{-- input hidden yang disembungikan hanya untuk menyimpan nilai yg diperlukan JS untuk proses tambah data tiket --}}
        <input type="hidden" name="user_id" id="user_id" value="{{ Auth::user()->id }}">
        <input type="hidden" name="schedule_id" id="schedule_id" value="{{ $schedule->id }}">
        <input type="hidden" name="hours" id="hours" value="{{ $hour }}">

        <div class="text-center p-2 w-100" style="cursor: pointer" id="btnOrder">
            <b>Ringaksan Order</b>
        </div>
    </div>
@endsection

@push('script')
    <script>
        // menyimpan data kursi yang dipilih
        let seats = [];
        let totalprice = 0;

        function selectedSeats(price, baris, nomorkursi, element){
            // buat A-1
            let seat = baris + '-' + nomorkursi;
            // cek apakah kursi sudah dipilih atau belum, dan cek dari apakah di array seats diatas atau ngga, jika ada dikembalikan indexnya
            let indexSeat = seats.indexOf(seat);
            //jika tidak ada berarti kursi baru dipilih, kalau gaada indexnya A-1
            if (indexSeat === -1) {
                // kalau gaada kasi warna biru terang dan simpan data kursi ke array diatas
                element.style.background = 'blue';
                seats.push(seat);
            } else {
                // jika ada, berarti ini klik kedua kali di kursi tsb, kembalikan ke warna biru tua dan hapus dari array
                element.style.background = '#112646';
                seats.splice(indexSeat, 1);
            }

            //  untuk tampilan harga & nomor kursi
            let totalPriceElement = document.querySelector("#totalPrice");
            let seatsElement = document.querySelector("#seats");
            // hitung harga dari parameter dikali jumlah kursi yang dipilih
            totalPrice = price * seats.length; //length : menghitung jumlah item array
            // simpan harga di elemnt HTML
            totalPriceElement.innerText = 'Rp. ' + totalPrice;
            // join(', ') untuk megabungkan array jadi string dengan pemisah tanda tertentu
            seatsElement.innerText = seats.join(', ');

            let btnOrder = document.querySelector("#btnOrder");
            // sets array isinya lebih dari sama dengan satu, aktifin btn order
            if (seats.length >= 1) {
                btnOrder.style.background = '#112646';
                btnOrder.style.color = 'white';
                // agar mengarah ke proses createticket
                btnOrder.onclick = createTicket;
            } else {
                btnOrder.style.background = '';
                btnOrder.style.color = 'black';
                btnOrder.onclick = null;
            }
        }

        function createTicket() {
            //AJAX (asynchronus javascript and XML) : proses ambil data dari/ke database. hanya bisa digunakan melalui JQuery $()
            $.ajax({
                url: "{{ route('tickets.store') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    user_id: $("#user_id").val(),
                    schedule_id: $("#schedule_id").val(),
                    hours: $("#hours").val(),
                    quantity: seats.length,
                    total_price: totalPrice,
                    rows_of_seats: seats,
                    // fillable : value
                },
                success: function(response) {
                    // console.log(response)
                    let ticketId = response.data.id;
                    window.location.href = `/tickets/${ticketId}/order`;
                },
                error: function(message) {
                    alert("terjadi kesalahan cok pas lagi buat data tiket!😭");
                }
            })
        }
    </script>

@endpush
