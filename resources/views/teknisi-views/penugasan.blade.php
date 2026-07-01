@extends('teknisi-views.layout')

@section('content')
    <div class="row">

        <div class="card">
            <div class="card-header">
                <h3>Data Penugasan</h3>
            </div>
            <div class="card-body">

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
                            <th>Teknisi</th>
                            <th>Keterangan Teknisi</th>
                            <th>Ulasan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $nomor = 0; ?>
                        @foreach ($dataPengaduan as $item)
                            <tr>
                                <td>{{ ++$nomor }}</td>
                                <td>{{ $item->user->username }}</td>
                                <td>{{ $item->subjek }}</td>
                                <td>{{ $item->kode_pengaduan }}{{ str_pad($item->nomor_urut, 3, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>{{ $item->keterangan }}</td>
                                <td>

                                    <div class="d-flex flex-wrap gap-2">
                                        <div class="btn-group-dropdown">
                                            <button
                                                class="btn btn-sm @if ($item->prioritas == 'Low') btn-outline-success @endif @if ($item->prioritas == 'Medium') btn-outline-warning @endif @if ($item->prioritas == 'High') btn-outline-danger @endif @if ($item->status == 'Proses') btn-outline-primary @endif dropdown-toggle"
                                                type="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">{{ $item->prioritas }}</button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ url('/teknisi/set-prioritas') }}/{{ $item->id }}/Low">Low</a>
                                                <a class="dropdown-item"
                                                    href="{{ url('/teknisi/set-prioritas') }}/{{ $item->id }}/Medium">Medium</a>
                                                <a class="dropdown-item"
                                                    href="{{ url('/teknisi/set-prioritas') }}/{{ $item->id }}/High">High</a>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <span
                                        class="badge @if ($item->prioritas == 'High') text-bg-danger @endif @if ($item->prioritas == 'Medium') text-bg-warning @endif @if ($item->prioritas == 'Low') text-bg-primary @endif ">{{ $item->prioritas }}</span> --}}
                                </td>

                                <td>{{ $item->teknisi?->username }}</td>
                                <td>{{ $item->keterangan_teknisi }}</td>
                                <td>{{ $item->ulasan }}</td>
                                <td>
                                    @if ($item->status == 'Done')
                                        <span class="badge bg-success">{{ $item->status }}</span>
                                    @else
                                        <div class="d-flex flex-wrap gap-2">
                                            <div class="btn-group-dropdown">
                                                <button class="btn btn-sm btn-warning dropdown-toggle" type="button"
                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">{{ $item->status }}</button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        onclick="statusHandler({{ $item->id }}, 'Waiting', 'status')">Waiting</a>
                                                    <a class="dropdown-item"
                                                        onclick="statusHandler({{ $item->id }}, 'Proses', 'status')">Proses</a>
                                                    <a class="dropdown-item" data-bs-toggle="modal"
                                                        data-bs-target="#modal{{ $item->id }}">Done</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Button trigger modal -->
                                    {{-- <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modal{{ $item->id }}">
                                        Keterangan
                                    </button> --}}


                                    <!-- Modal -->
                                    <div class="modal fade" id="modal{{ $item->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Keterangan
                                                    </h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ url('/teknisi/edit-keterangan') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="pengaduan_id"
                                                            value="{{ $item->id }}">
                                                        <label for="" class="form-label">Keterangan</label>
                                                        <textarea name="keterangan_teknisi" class="form-control mb-3" id="" cols="30" rows="10"
                                                            placeholder="Keterangan">{{ $item->keterangan_teknisi }}</textarea>

                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Save</button>

                                                    </form>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </td>
                                <td>
                                    <!-- Button trigger modal -->
                                    @if ($item->foto != null)
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#modalFoto{{ $item->id }}">
                                            Lihat Foto
                                        </button>
                                    @endif
                                    <a href="{{ url('/teknisi/detail-pengaduan') }}/{{ $item->id }}"
                                        class="btn btn-success btn-sm">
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
                                                    <img class="w-100 h-100"
                                                        src="{{ asset('storage') }}/{{ $item->foto }}" alt="">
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

    @push('script')
        <script>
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
