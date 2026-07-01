@extends('admin-views.layout')

@section('content')
    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-md-6 col-xl-3">
            <a href="#">

                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">Pengaduan</h6>
                        <h4 class="mb-3">
                            <span class="badge bg-light-primary border border-primary"><i class="ti ti-check"></i>
                                {{ $jumlahPengaduan }}</span>
                        </h4>
                        <p class="mb-0 text-muted text-sm">Total laporan masuk
                            {{-- <span
                                    class="text-primary">35,000</span> this year --}}
                        </p>
                    </div>
                </div>

            </a>
        </div>

        <div class="col-md-6 col-xl-3">
            <a href="#">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">Belum Selesai</h6>
                        <h4 class="mb-3"><span class="badge bg-light-success border border-success"><i
                                    class="ti ti-trending-up"></i> {{ $jumlahPengaduanBelumSelesai }}</span></h4>
                        <p class="mb-0 text-muted text-sm">Total pengaduan selesai
                            {{-- <span
                                    class="text-success">8,900</span> this year</p> --}}
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3">
            <a href="#">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">Terselesaikan</h6>
                        <h4 class="mb-3"><span class="badge bg-light-success border border-success"><i
                                    class="ti ti-trending-up"></i> {{ $jumlahPengaduanDone }}</span></h4>
                        <p class="mb-0 text-muted text-sm">Total pengaduan selesai
                            {{-- <span
                                    class="text-success">8,900</span> this year</p> --}}
                    </div>
                </div>
            </a>
        </div>



        <div class="col-md-6 col-xl-3">
            <a href="#">

                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">High Priority</h6>
                        <h4 class="mb-3">
                            <span class="badge bg-light-warning border border-warning"><i class="ti ti-trending-down"></i>
                                {{ $jumlahPengaduanHigh }}</span>
                        </h4>
                        <p class="mb-0 text-muted text-sm">Total pengaduan prioritas tinggi

                            {{-- <span
                                    class="text-warning">1,943</span> this year</p> --}}
                    </div>
                </div>

            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="#">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">Middle Priority</h6>
                        <h4 class="mb-3"> <span class="badge bg-light-danger border border-danger"><i
                                    class="ti ti-trending-down"></i> {{ $jumlahPengaduanMedium }}</span></h4>
                        <p class="mb-0 text-muted text-sm">Total pengaduan prioritas sedang
                            {{-- <span
                                    class="text-danger">$20,395</span> this year --}}
                        </p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3">
            <a href="#">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted fw-bold">Low Priority</h6>
                        <h4 class="mb-3"> <span class="badge bg-light-danger border border-danger"><i
                                    class="ti ti-trending-down"></i> {{ $jumlahPengaduanLow }}</span></h4>
                        <p class="mb-0 text-muted text-sm">Total pengaduan prioritas rendah
                            {{-- <span
                                    class="text-danger">$20,395</span> this year --}}
                        </p>
                    </div>
                </div>
            </a>
        </div>


    </div>
@endsection
