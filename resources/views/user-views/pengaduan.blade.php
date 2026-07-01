@extends('user-views.layout')

@section('content')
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

                <a href="{{ url('/user/form-pengaduan') }}" class="btn btn-primary mb-2">Tambah</a>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Subjek</th>
                                <th>Kode Pengaduan</th>
                                <th>Kategori</th>
                                <th>Keterangan</th>
                                <th>Prioritas</th>
                                <th>Tanggal</th>
                                <th>Teknisi</th>
                                <th>Keterangan Teknisi</th>
                                <th>Tanggal Selesai</th>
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
                                    <td>{{ $item->user->username }}</td>
                                    <td>{{ $item->subjek }}</td>
                                    <td>{{ $item->kode_pengaduan }}{{ str_pad($item->nomor_urut, 3, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td>{{ $item->kategori }}</td>
                                    <td>{{ $item->keterangan }}</td>
                                    <td>
                                        @if ($item->prioritas == 'Low')
                                            <span class="badge bg-success">{{ $item->prioritas }}</span>
                                        @endif

                                        @if ($item->prioritas == 'Medium')
                                            <span class="badge bg-warning">{{ $item->prioritas }}</span>
                                        @endif

                                        @if ($item->prioritas == 'High')
                                            <span class="badge bg-danger">{{ $item->prioritas }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $item->created_at }}
                                    </td>
                                    <td>{{ $item->teknisi?->username }}</td>
                                    {{-- <td>{{ $item->teknisi == null ? '-' : $item->teknisi->nama }}</td> --}}
                                    <td>{{ $item->keterangan_teknisi }}</td>
                                    <td>{{ $item->tanggal_selesai }}</td>
                                    <td>{{ $item->ulasan }}</td>
                                    <td>

                                        @if ($item->status != 'Done')
                                            <span class="badge bg-warning">{{ $item->status }}</span>
                                        @endif

                                        {{-- @if ($item->status == 'Waiting')
                                        <span class="badge bg-warning">{{ $item->status }}</span>
                                    @endif

                                    @if ($item->status == 'Proses')
                                        <span class="badge bg-info">{{ $item->status }}</span>
                                    @endif --}}

                                        @if ($item->status == 'Done')
                                            <span class="badge bg-success">{{ $item->status }}</span>
                                        @endif


                                    </td>
                                    <td>
                                        @if ($item->status == 'Request')
                                            <button class="btn btn-sm btn-danger"
                                                onclick="deletePengaduan('{{ $item->id }}')">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                                    <path
                                                        d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5" />
                                                </svg>

                                            </button>
                                        @endif
                                        {{-- <div class="d-flex flex-wrap gap-2">
                                        <div class="btn-group-dropdown">
                                            <button class="btn btn-outline-primary dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">Status</button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="#!">Waiting</a>
                                                <a class="dropdown-item" href="#!">Proses</a>
                                                <a class="dropdown-item" href="#!">Done</a>
                                            </div>
                                        </div>
                                    </div> --}}

                                        <!-- Button trigger modal -->
                                        @if ($item->foto != null)
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#modalFoto{{ $item->id }}">
                                                Lihat Foto
                                            </button>
                                        @endif

                                        <a href="{{ url('/user/detail-pengaduan') }}/{{ $item->id }}"
                                            class="btn btn-sm btn-success">Detail</a>

                                        <!-- Modal -->
                                        <div class="modal fade" id="modalFoto{{ $item->id }}" tabindex="-1"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Foto Kerusakan
                                                        </h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <img class="w-100 h-100"
                                                            src="{{ asset('storage') }}/{{ $item->foto }}"
                                                            alt="">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="button" class="btn btn-primary">Save changes</button>
                                                    </div>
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
        </div>

    </div>

    <div id="modal-container">
        <div id="exampleModalCenter" class="modal fade" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                {{-- content --}}
                <div class="modal-content">
                    <form action="" onsubmit="handleSubmit(event)">

                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalCenterTitle">Tambah Pengaduan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">

                            <div class="alert alert-primary">
                                <div class="media align-items-center">
                                    <i class="ti ti-info-circle h2 f-w-400 mb-0"></i>
                                    <div class="media-body ms-3"> Pengaduan segera ditindak lanjuti. </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="exampleInputPassword1">Perihal <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="subjek" class="form-control" id="exampleInputPassword1"
                                    placeholder="Perihal">

                            </div>

                            <div class="form-group">
                                <label class="form-label" for="exampleInputPassword1">Kategori Masalah <span
                                        class="text-danger">*</span></label>
                                <select name="kategori" class="form-select" id="">
                                    <option>Pilih</option>
                                    <option value="Hardware">Hardware</option>
                                    <option value="Software">Software</option>
                                    <option value="Jaringan">Jaringan</option>
                                </select>

                            </div>

                            <div class="form-group">
                                <label class="form-label" for="exampleSelect1">Prioritas <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" name="prioritas" id="exampleSelect1">
                                    <option>Pilih</option>
                                    <option>Low</option>
                                    <option>Medium</option>
                                    <option>High</option>
                                </select>
                            </div>

                            <div class="form-group mb-0">
                                <label class="form-label" for="exampleTextarea">Keterangan <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" name="keterangan" id="exampleTextarea" rows="3"></textarea>
                            </div>

                            <div class="form-group mb-0">
                                <label class="form-label" for="exampleTextarea">Foto <span
                                        class="text-danger">*</span></label>
                                <input type="file" name="foto" accept="image/*" capture="camera">
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>

                {{-- end content --}}
            </div>
        </div>
    </div>

    <script>
        function handleSubmit(event) {

            event.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ route('pengaduan.store') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    // perihal: "Perihal"
                    "subjek": event.target.subjek.value,
                    "prioritas": event.target.prioritas.value,
                    "keterangan": event.target.keterangan.value,
                    "kategori": event.target.kategori.value
                },
                dataType: "json",
                success: function(response) {
                    console.log(response);

                    if (response.status == 201) {
                        Swal.fire({
                            title: "OKE!",
                            text: "Pengaduan akan segera ditindak lanjuti!",
                            icon: "success"
                        });
                    }
                },
                error: function(error) {
                    // console.log(error);
                    console.log(error);

                    if (error.status == 403) {
                        const errorMessage = JSON.parse(error.responseText);
                        var allMessage = ``;
                        for (const element in errorMessage.error) {
                            for (const message of errorMessage.error[element]) {
                                allMessage += `<p class="text-danger">${message}</p>`;
                            }

                        }
                        Swal.fire({
                            title: "Ooppss!",
                            icon: "error",
                            html: allMessage
                        });

                    }

                }
            });
        }

        function deletePengaduan(idPengaduan) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            $.ajax({
                type: "DELETE",
                url: `http://127.0.0.1:8000/pengaduan/${idPengaduan}`,
                dataType: "json",
                // headers: {
                //     'X-CSRF-TOKEN': '{{ csrf_token() }}'
                // },
                success: function(response) {
                    if (response.status == 200) {
                        Swal.fire({
                            title: "OKE!",
                            text: "Pengaduan berhasil dihapus!",
                            icon: "success"
                        }).then(() => {
                            location.reload();
                        });
                    }
                },
                error: function(error) {
                    if (error.status == 403) {
                        Swal.fire({
                            title: "OKE!",
                            text: "Pengaduan sedang diproses!",
                            icon: "error"
                        })

                    }
                }
            });

        }
    </script>
@endsection
