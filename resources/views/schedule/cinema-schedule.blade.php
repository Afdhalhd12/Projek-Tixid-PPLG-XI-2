@extends('templates.app')
@section('content')
    <div class="container pt-5">
        <div class="w-75 d-block m-auto d-flex justify-content-center card">
            <div class="card-body">
                {{-- Karena data schedules diambil dari get dan data lebih dari satu, maka untuk mengamnil data cinema nya ambil dari 1 data aja index 0 --}}
                <i class="fa-solid fa-location-dot me-3"></i>{{ $schedules[0]['cinema']['location'] }}
                <hr>
                @foreach ($schedules as $schedule)
                    <div class="my-2">
                        <div class="d-flex">
                            <div style="width: 150px; height: 200px">
                                <img src="{{ asset('storage/' . $schedule['movie']['poster']) }}" alt=""
                                    class="w-100">
                            </div>
                            <div class="ms-5 mt-4">
                                <h5>{{ $schedule['movie']['title'] }}</h5>
                                <table>
                                    <tr>
                                        <td><b class="text-secondary">Genre</b></td>
                                        <td class="px-3"></td>
                                        <td>{{ $schedule['movie']['genre'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secondary">Duration</b></td>
                                        <td class="px-3"></td>
                                        <td>{{ $schedule['movie']['duration'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secondary">Sutradara</b></td>
                                        <td class="px-3"></td>
                                        <td>{{ $schedule['movie']['director'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secondary">Rating Usia</b></td>
                                        <td class="px-3"></td>
                                        <td class="badge badge-success">{{ $schedule['movie']['age_rating'] }}+</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secondary">Deskripsi</b></td>
                                        <td class="px-3"></td>
                                        <td style="max-width: 400px; text-align: justify;">
                                            {{ $schedule['movie']['description'] }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-between">
                            <div class="mt-4 ms-3">
                                <b>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                            </div>
                        </div>


                        <div class="d-flex gap-3 ps-3 my-2">
                            @foreach ($schedule['hours'] as $index => $hours)
                                {{-- this : mengirimkan element html agar dapat dimanipulasi oleh js --}}
                                <div class="btn btn-outline-secondary" style="cursor: pointer;"
                                    onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}',this)">
                                    {{ $hours }}</div>
                            @endforeach
                        </div>
                    </div>
                    <hr>
                @endforeach
            </div>
        </div>
        <div class="p-2 bg-light text-center w-100 fixed-bottom" id="wrapBtn">
            {{-- disabled button = kalau di a href= pake nya href="(javascript:void(0)" --}}
            <a href="javascript:void(0)" id="btnTicket"><i class="fa-solid fa-ticket"></i> BELI TIKET</a>
        </div>
    @endsection

    @push('script')
        <script>
            //menyimpan element sebelumnnya yang pernah di klik
            let elementBefore = null;

            function selectedHour(scheduleId, hourId, el) {
                //Jika elemen sebelumnya ada, dan sekarang pindah ke element lain kliknya, ubah element sebelumnya jadi putih lagi
                if (elementBefore) {
                    //ubah styling css : style.property
                    elementBefore.style.background = "";
                    elementBefore.style.color = "";
                    //property css kebab (border-coolor) di js jadi camel (borderColor)
                    elementBefore.style.borderColor = "";
                }
                // kasi warna ke element baru
                el.style.background = "#112646";
                el.style.color = "white";
                el.style.borderColor = "#112646";
                //update element sebelumnya pake element baru
                elementBefore = el;

                let wrapBtn = document.querySelector('#wrapBtn');
                let btnTicket = document.querySelector('#btnTicket');
                //Kasi warna biru ke div dan hilangkan warna abu
                //warna abu dari 'bg-light' class bootstrap
                wrapBtn.classList.remove('bg-light');
                wrapBtn.style.background = "#112646";
                //siapkan route
                //:buat replace
                //yang gaada : samain sama ini route
                let url = "{{ route('schedules.show-seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}"
                    .replace(':scheduleId', scheduleId) //ubah parameter (:) dengan value dari js
                    .replace(':hourId', hourId);
                // Isi url ke href btnTicket
                btnTicket.href = url;
                btnTicket.style.color = 'white';

            }
        </script>
