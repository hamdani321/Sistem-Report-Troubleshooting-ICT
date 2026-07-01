@extends('admin-views.layout')

@section('content')
    @push('css')
        <style>
            .table-wrapper {
                overflow-x: auto;
            }
        </style>
    @endpush

    <div class="row">

        <div class="card">
            <div class="card-header">
                <h3>Data Pengaduan</h3>
            </div>
            <div class="card-body">


                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                @if (session('danger'))
                    <div class="alert alert-danger">
                        {{ session('danger') }}
                    </div>
                @endif

                <form class="row g-3 align-items-center" action="{{ url('/admin/download-rekap-bulanan') }}"
                    id="form-export-data" method="POST">
                    @csrf
                    <h4>Download Rekap Bulanan</h4>
                    <!-- Start Date -->
                    <div class="col-md-4">
                        <label for="start_date" class="form-label fw-semibold">Dari</label>
                        <input type="date" id="start_date" name="start_date"
                            class="form-control @error('start_date')
                            is-invalid
                        @enderror">
                        @error('start_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- End Date -->
                    <div class="col-md-4">
                        <label for="end_date" class="form-label fw-semibold">Sampai</label>
                        <input type="date" id="end_date" name="end_date"
                            class="form-control @error('end_date')
                            is-invalid
                        @enderror">
                        @error('end_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Button -->
                    <div class="col-md-4">
                        <label for="end_date" class="form-label fw-semibold">Export</label>
                        <button type="button" onclick="showData()" class="btn btn-primary w-100" data-bs-toggle="modal"
                            data-bs-target="#exampleModal">
                            <i class="bi bi-search"></i> Export
                        </button>
                    </div>
                </form>

                <table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Pengaduan</th>
                            <th>Nama</th>
                            <th>Subjek</th>
                            <th>Kode Pengaduan</th>
                            <th>Keterangan</th>
                            <th>Teknisi Petugas</th>
                            <th>Prioritas</th>
                            <th>Tanggal Selesai</th>
                            <th>Keterangan Teknisi</th>
                            <th>Ulasan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $nomor = 1;
                        @endphp
                        @foreach ($dataPengaduan as $item)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $item->created_at }}</td>
                                <td>{{ $item->user->username }}</td>
                                <td>{{ $item->subjek }}</td>
                                <td>{{ $item->kode_pengaduan }}{{ str_pad($item->nomor_urut, 3, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $item->keterangan }}</td>
                                {{-- <td>{{}}</td> --}}

                                <td>

                                    <div class="dropdown">
                                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            {{ $item->teknisi == null ? 'Pilih Teknisi' : $item->teknisi->username }}
                                        </button>
                                        <ul class="dropdown-menu">
                                            @foreach ($dataTeknisi as $teknisi)
                                                <li><a class="dropdown-item"
                                                        href="{{ url('/admin/set-teknisi') }}/{{ $item->id }}/{{ $teknisi->id }}">{{ $teknisi->username }}</a>
                                                </li>
                                            @endforeach
                                            {{-- <li><a class="dropdown-item" href="#">Action</a></li>
                                            <li><a class="dropdown-item" href="#">Another action</a></li>
                                            <li><a class="dropdown-item" href="#">Something else here</a></li> --}}
                                        </ul>
                                    </div>


                                </td>
                                {{-- <td>{{ $item->teknisi?->username }}</td> --}}
                                <td>
                                    <span
                                        class="badge rounded-pill text-bg-secondary @if ($item->prioritas == 'Low') text-bg-success @endif @if ($item->prioritas == 'Medium') text-bg-warning @endif @if ($item->prioritas == 'High') text-bg-danger @endif">{{ $item->prioritas }}</span>
                                    {{-- <div class="d-flex flex-wrap gap-2">
                                        <div class="btn-group-dropdown">
                                            <button
                                                class="btn @if ($item->prioritas == 'Low') btn-outline-secondary @endif @if ($item->prioritas == 'Medium') btn-outline-warning @endif @if ($item->prioritas == 'High') btn-outline-danger @endif dropdown-toggle"
                                                type="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">{{ $item->prioritas }}</button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    onclick="statusHandler({{ $item->id }}, 'Low', 'prioritas')">Low</a>
                                                <a class="dropdown-item"
                                                    onclick="statusHandler({{ $item->id }}, 'Medium', 'prioritas')">Medium</a>
                                                <a class="dropdown-item"
                                                    onclick="statusHandler({{ $item->id }}, 'High', 'prioritas')">High</a>
                                            </div>
                                        </div>
                                    </div> --}}
                                </td>
                                <td>{{ $item->tanggal_selesai == null ? '-' : $item->tanggal_selesai }}</td>
                                <td>{{ $item->keterangan_teknisi == null ? '-' : $item->keterangan_teknisi }}</td>
                                <td>{{ $item->ulasan }}</td>
                                <td>

                                    <span
                                        class="badge rounded-pill text-bg-secondary @if ($item->status != 'Done') text-bg-warning @endif @if ($item->status == 'Done') text-bg-success @endif">{{ $item->status }}</span>

                                    <!-- <div class="d-flex flex-wrap gap-2">
                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="btn-group-dropdown">
                                                                                                                                                                                                                                                                                                                                                                                                                                <button
                                                                                                                                                                                                                                                                                                                                                                                                                                    class="btn @if ($item->status == 'Request') btn-outline-danger @endif @if ($item->status == 'Done') btn-outline-success @endif @if ($item->status == 'Waiting') btn-outline-secondary @endif @if ($item->status == 'Proses') btn-outline-primary @endif dropdown-toggle"
                                                                                                                                                                                                                                                                                                                                                                                                                                    type="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                                                                                                                                                                                                                                                                                                                                                                                                                    aria-expanded="false">{{ $item->status }}</button>
                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="dropdown-menu">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <a class="dropdown-item"
                                                                                                                                                                                                                                                                                                                                                                                                                                        onclick="statusHandler({{ $item->id }}, 'Waiting', 'status')">Waiting</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                    <a class="dropdown-item"
                                                                                                                                                                                                                                                                                                                                                                                                                                        onclick="statusHandler({{ $item->id }}, 'Proses', 'status')">Proses</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                    <a class="dropdown-item"
                                                                                                                                                                                                                                                                                                                                                                                                                                        onclick="statusHandler({{ $item->id }}, 'Done', 'status')">Done</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                        </div> -->


                                </td>

                                <td>
                                    <!-- Button trigger modal -->
                                    @if ($item->foto != null)
                                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                            data-bs-target="#modalFoto{{ $item->id }}">
                                            Lihat Foto
                                        </button>
                                    @endif

                                    <a href="{{ asset('/admin/detail-pengaduan') }}/{{ $item->id }}" type="button"
                                        class="btn btn-sm btn-primary">
                                        Detail
                                    </a>
                                    <!-- Modal -->
                                    <div class="modal fade" id="modalFoto{{ $item->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Foto Kerusakan</h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    @if ($item->foto != null)
                                                        <img class="w-100 h-100"
                                                            src="{{ asset('storage') }}/{{ $item->foto }}"
                                                            alt="">
                                                    @else
                                                        <h5>Tidak ada foto</h5>
                                                    @endif
                                                </div>
                                                {{-- <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary">Simpan</button>
                                                </div> --}}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div id="modal-export-container">

            <!-- Modal -->
            <div class="modal fade modal-xl" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Export Data</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Pelapor</th>
                                            <th>Tanggal Pengaduan</th>
                                            <th>Perihal</th>
                                            <th>Keterangan</th>
                                            <th>Teknisi Petugas</th>
                                            <th>Prioritas</th>
                                            <th>Tanggal Selesai</th>
                                            <th>Keterangan Teknisi</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body"></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>

                            <div class="dropdown">
                                <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    EXPORT
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" onclick="downloadExcel()">Excel</a></li>

                                    <li><a class="dropdown-item" onclick="downloadPDF()">PDF</a></li>
                                </ul>
                            </div>
                            {{-- <button type="button" class="btn btn-primary" onclick="downloadData()">Export</button> --}}
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    @push('script')
        <script>
            function downloadExcel() {
                $("#form-export-data").submit();
            }

            function downloadPDF() {
                const startDate = $("#start_date").val();
                const endDate = $("#end_date").val();

                if (!confirm('Download invoice ini?')) return;

                window.location.href = `{{ url('/admin/pengaduan/download-pdf') }}/${startDate}/${endDate}`;

                // const link = document.createElement('a');
                // link.href = `{{ url('/admin/pengaduan/download-pdf') }}/${startDate}/${endDate}`;
                // link.download = 'laporan.pdf';
                // document.body.appendChild(link);
                // link.click();
                // document.body.removeChild(link);
            }

            function showData() {
                const startDate = $("#start_date").val();
                const endDate = $("#end_date").val();
                $.get(`{{ url('/admin/data-export') }}/${startDate}/${endDate}`, {},
                    function(data, textStatus, jqXHR) {
                        var htmlTable = ``;
                        var nomor = 1;
                        data.data.forEach(element => {
                            console.log(element);

                            htmlTable += `
                            <tr>
                                <td>${nomor++}</td>
                                <td>${element.user.username}</td>
                                <td>${formatDateTime(new Date(element.created_at))}</td>
                                <td>${element.subjek}</td>
                                <td>${element.keterangan}</td>
                                <td>${element.teknisi != null ? element.teknisi.username : '-'}</td>
                                <td>${element.prioritas}</td>
                                <td>${element.tanggal_selesai == null ? "-" : element.tanggal_selesai}</td>
                                <td>${element.keterangan_teknisi == null ? "-" : element.keterangan_teknisi}</td>
                                <td>${element.status}</td>
                            </tr>
                            `
                        });

                        $("#table-body").html(htmlTable);
                    },
                    "json"
                );
            }

            function formatDateTime(date = new Date()) {
                const pad = (n) => String(n).padStart(2, '0');

                return (
                    date.getFullYear() + '-' +
                    pad(date.getMonth() + 1) + '-' +
                    pad(date.getDate()) + ' ' +
                    pad(date.getHours()) + ':' +
                    pad(date.getMinutes()) + ':' +
                    pad(date.getSeconds())
                );
            }
        </script>

        <script>
            function onSelectChange(event, id) {
                $.ajax({
                    type: "PATCH",
                    url: `http://127.0.0.1:8000/admin-set-teknisi/${id}`,
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    data: {
                        teknisi_id: event.target.value,
                    },
                    dataType: "json",
                    success: function(response) {

                        if (response.status == 200) {
                            Swal.fire({
                                title: "Good job!",
                                text: "Berhasil ubah status!",
                                icon: "success"
                            });
                        }
                    }
                });
                // console.log(event.target.value);

            }

            function statusHandler(id, status, kolom) {
                $.ajax({
                    type: "PATCH",
                    url: `http://127.0.0.1:8000/admin-pengaduan/${id}`,
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    data: {
                        kolom: kolom,
                        status: status
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status == 200) {
                            Swal.fire({
                                title: "Good job!",
                                text: "Berhasil ubah status!",
                                icon: "success"
                            });
                        }
                    }
                });
            }
        </script>
    @endpush
@endsection
