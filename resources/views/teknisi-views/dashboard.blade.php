@extends('teknisi-views.layout')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h3>Proses Pengaduan</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">

        {{-- <div class="col-md-12">
            <div class="card">
                <div class="card-body">

                </div>
            </div>
        </div> --}}

        <div class="row mb-3">
            <div class="col-md-2">

            </div>

            <div class="col-md-2">

            </div>
            <div class="col-md-2">

            </div>
            <div class="col-md-2">

            </div>
            <div class="col-md-2">

            </div>

            <div class="col-md-2">
                <input type="date" onchange="onProsesPengaduanChange(event)" id="tanggal-proses-pengaduan"
                    class="form-control">

            </div>
        </div>


        <!-- [ sample-page ] start -->
        <div class="col-md-4">
            <a href="#">

                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">Total Pengaduan</h6>
                        <h4 class="mb-3">
                            <span id="total-jumlah-pengaduan" class="badge bg-light-primary border border-primary"><i
                                    class="ti ti-check"></i>
                                {{ $jumlahPengaduan }}</span>
                        </h4>
                        <p id="title-jumlah-jaringan">Jaringan : {{ $countJaringan }}</p>
                        <p id="title-jumlah-software">Software : {{ $countSoftware }}</p>
                        {{-- <p class="mb-0 text-muted text-sm">Total laporan masuk</p> --}}
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="#">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">Total Belum Selesai</h6>
                        <h4 class="mb-3"><span id="total-jumlah-pengaduan-belum-done"
                                class="badge bg-light-warning border border-warning"><i class="ti ti-trending-up"></i>
                                {{ $jumlahPengaduanBelumSelesai }}</span></h4>
                        {{-- <p class="mb-0 text-muted text-sm">Total pengaduan selesai</p> --}}
                        {{-- <span
                                    class="text-success">8,900</span> this year</p> --}}
                        <p id="title-jaringan-belum-selesai">Jaringan : {{ $countJaringanBelumSelesai }}</p>
                        <p id="title-software-belum-selesai">Software : {{ $countSoftwareBelumSelesai }}</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="#">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">Total Terselesaikan</h6>
                        <h4 class="mb-3"><span id="total-jumlah-pengaduan-done"
                                class="badge bg-light-success border border-success"><i class="ti ti-trending-up"></i>
                                {{ $jumlahPengaduanDone }}</span></h4>
                        <p id="title-jaringan-selesai">Jaringan : {{ $countJaringanSudahSelesai }}</p>
                        <p id="title-software-selesai">Software : {{ $countSoftwareSudahSelesai }}</p>
                        {{-- <p class="mb-0 text-muted text-sm">Total pengaduan selesai</p> --}}
                        {{-- <span
                                    class="text-success">8,900</span> this year</p> --}}
                    </div>
                </div>
            </a>
        </div>

    </div>



    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h3>Rekap Prioritas</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="row mb-3">
            <div class="col-md-2">

            </div>

            <div class="col-md-2">

            </div>
            <div class="col-md-2">

            </div>
            <div class="col-md-2">

            </div>
            <div class="col-md-2">

            </div>


            <div class="col-md-2">
                <input type="date" onchange="onRekapPrioritasTanggalChange(event)" class="form-control">

            </div>
        </div>
        <div class="col-md-4">
            <a href="#">

                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">High Priority</h6>
                        <h4 class="mb-3">
                            <span id="prioritas-high" class="badge bg-light-danger border border-danger"><i
                                    class="ti ti-trending-down"></i>
                                {{ $jumlahPengaduanHigh }}</span>
                        </h4>
                        <p id="title-rekap-high-jaringan">Jaringan : {{ $jumlahPengaduanJaringanHigh }}</p>
                        <p id="title-rekap-high-software">Software : {{ $jumlahPengaduanSoftwareHigh }}</p>
                        {{-- <p class="mb-0 text-muted text-sm">Total pengaduan prioritas tinggi</p> --}}

                        {{-- <span
                                    class="text-warning">1,943</span> this year</p> --}}
                    </div>
                </div>

            </a>
        </div>
        <div class="col-md-4">
            <a href="#">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">Medium Priority</h6>
                        <h4 class="mb-3"> <span id="prioritas-medium"
                                class="badge bg-light-warning border border-warning"><i class="ti ti-trending-down"></i>
                                {{ $jumlahPengaduanMedium }}</span></h4>
                        <p id="title-rekap-medium-jaringan">Jaringan : {{ $jumlahPengaduanJaringanMedium }}</p>
                        <p id="title-rekap-medium-software">Software : {{ $jumlahPengaduanSoftwareMedium }}</p>
                        {{-- <p class="mb-0 text-muted text-sm">Total pengaduan prioritas sedang</p> --}}
                        {{-- <span
                                    class="text-danger">$20,395</span> this year --}}
                        </p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="#">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">Low Priority</h6>
                        <h4 class="mb-3"> <span id="prioritas-low" class="badge bg-light-success border border-success"><i
                                    class="ti ti-trending-down"></i> {{ $jumlahPengaduanLow }}</span></h4>
                        <p id="title-rekap-low-jaringan">Jaringan : {{ $jumlahPengaduanJaringanLow }}</p>
                        <p id="title-rekap-low-software">Software : {{ $jumlahPengaduanSoftwareLow }}</p>
                        {{-- <p class="mb-0 text-muted text-sm">Total pengaduan prioritas rendah</p> --}}
                        {{-- <span
                                    class="text-danger">$20,395</span> this year --}}
                        </p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    @push('script')
        <script>
            function onRekapPrioritasTanggalChange(event) {
                console.log(event.target.value);

                $.get("{{ url('/teknisi/get-total-rekap') }}", {
                        'tanggal': event.target.value
                    },
                    function(response, textStatus, jqXHR) {
                        console.log(response);
                        document.getElementById('title-rekap-low-jaringan').innerHTML =
                            `Jaringan : ${response.data.jumlahPengaduanJaringanLow}`;
                        document.getElementById('title-rekap-low-software').innerHTML =
                            `Software : ${response.data.jumlahPengaduanSoftwareLow}`;

                        document.getElementById('title-rekap-medium-jaringan').innerHTML =
                            `Jaringan : ${response.data.jumlahPengaduanJaringanMedium}`;
                        document.getElementById('title-rekap-medium-software').innerHTML =
                            `Software : ${response.data.jumlahPengaduanSoftwareMedium}`;

                        document.getElementById('title-rekap-high-jaringan').innerHTML =
                            `Jaringan : ${response.data.jumlahPengaduanJaringanHigh}`;
                        document.getElementById('title-rekap-high-software').innerHTML =
                            `Software : ${response.data.jumlahPengaduanSoftwareHigh}`;

                        document.getElementById('prioritas-high').innerHTML =
                            `<i class="ti ti-trending-down"></i> ${response.data.jumlahPengaduanHigh}`;
                        document.getElementById('prioritas-medium').innerHTML =
                            `<i class="ti ti-trending-down"></i> ${response.data.jumlahPengaduanMedium}`;
                        document.getElementById('prioritas-low').innerHTML =
                            `<i class="ti ti-trending-down"></i> ${response.data.jumlahPengaduanLow}`;

                    },
                    "json"
                );
            }

            function onProsesPengaduanChange(event) {

                $.get(`{{ url('/teknisi/get-total-pengaduan') }}`, {
                        // "tanggal": $("#tanggal-proses-pengaduan").val()
                        "tanggal": event.target.value
                    },
                    function(response, textStatus, jqXHR) {
                        console.log(response.data);

                        document.getElementById('title-jaringan-belum-selesai').innerHTML =
                            `Jaringan : ${response.data.countJaringanBelumSelesai}`;
                        document.getElementById('title-software-belum-selesai').innerHTML =
                            `Software : ${response.data.countSoftwareBelumSelesai}`;

                        document.getElementById("title-jumlah-software").innerHTML =
                            `Software : ${response.data.countSoftware}`;
                        document.getElementById("title-jumlah-jaringan").innerHTML =
                            `Jaringan : ${response.data.countJaringan}`;

                        document.getElementById("title-jaringan-selesai").innerHTML =
                            `Jaringan : ${response.data.countJaringanSudahSelesai}`;
                        document.getElementById("title-software-selesai").innerHTML =
                            `Software : ${response.data.countSoftwareSudahSelesai}`;

                        document.getElementById("total-jumlah-pengaduan").innerHTML =
                            `<i class="ti ti-check"></i> ${response.data.countJumlahPengaduan}`;
                        document.getElementById("total-jumlah-pengaduan-done").innerHTML =
                            `<i class="ti ti-trending-up"></i> ${response.data.countJumlahPengaduanDone}`;
                        document.getElementById("total-jumlah-pengaduan-belum-done").innerHTML =
                            `<i class="ti ti-trending-up"></i> ${response.data.countJumlahPengaduanBelumDone}`;
                    },
                    "json"
                );

            }
        </script>
    @endpush
@endsection
