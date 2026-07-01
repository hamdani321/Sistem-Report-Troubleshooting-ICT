@extends('user-views.layout')

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3>Detail Pengaduan</h3>
                </div>

                <div class="card-body">

                    <div class="card-body">

                        <table class="table table-striped">

                            <tbody>
                                <tr>
                                    <td colspan="2">
                                        <h4>Data Pengaduan</h4>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Tangal Pengaduan</td>
                                    <td>{{ $pengaduan->created_at }}</td>

                                </tr>
                                <tr>
                                    <td>Perihal</td>
                                    <td>{{ $pengaduan->subjek }}</td>

                                </tr>
                                <tr>
                                    <td>Kategori</td>
                                    <td>{{ $pengaduan->kategori }}</td>

                                </tr>
                                <tr>
                                    <td>Keterangan</td>
                                    <td>{{ $pengaduan->keterangan }}</td>

                                </tr>
                                <tr>
                                    <td>Prioritas</td>
                                    <td>{{ $pengaduan->prioritas }}</td>

                                </tr>


                                <tr>
                                    <td colspan="2">
                                        <h4>Data Pengerjaan</h4>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Keterangan Teknisi</td>
                                    <td>{{ $pengaduan->keterangan_teknisi }}</td>

                                </tr>
                                <tr>
                                    <td>Tanggal Selesai</td>
                                    <td>{{ $pengaduan->tanggal_selesai }}</td>

                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>{{ $pengaduan->status }}</td>
                                </tr>
                                <tr>
                                    <td>Teknisi</td>

                                    <td>{{ $pengaduan->teknisi?->username }}</td>
                                    {{-- <td>{{ $pengaduan->teknisi != null ? $pengaduan->teknisi->nama : '-' }}</td> --}}

                                </tr>

                                <tr>
                                    <td>Foto</td>
                                    <td><button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#exampleModal">Lihat Gambar</button>


                                        <!-- Modal -->
                                        <div class="modal fade" id="exampleModal" tabindex="-1"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Foto Pengaduan
                                                        </h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <img class="w-100 h-100"
                                                            src="{{ asset('/storage') }}/{{ $pengaduan->foto }}"
                                                            alt="">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>



                                    </td>
                                </tr>
                            </tbody>

                        </table>

                        <form action="{{ route('user.kirim.ulasan') }}" method="POST">

                            @csrf

                            <input type="hidden" name="pengaduan_id" value="{{ $pengaduan->id }}">

                            <label for="" class="form-label">Ulasan</label>
                            <textarea name="ulasan" class="form-control mb-3" id="" cols="30" rows="5"> {{ $pengaduan->ulasan }}</textarea>

                            <button class="btn btn-sm btn-primary">SIMPAN</button>

                        </form>

                        {{-- <h4>Data Pengaduan</h4>
                        <label for="" class="form-label">Perihal</label>
                        <input type="text" class="form-control mb-3" readonly value="{{ $pengaduan->subjek }}">

                        <label for="" class="form-label">Kategri</label>
                        <input type="text" class="form-control mb-3" readonly value="{{ $pengaduan->kategori }}">

                        <label for="" class="form-label">Keterangan</label>
                        <input type="text" class="form-control mb-3" readonly value="{{ $pengaduan->keterangan }}">

                        <label for="" class="form-label">Prioritas</label>
                        <input type="text" class="form-control mb-3" readonly value="{{ $pengaduan->prioritas }}">

                        <hr>

                        <h4>Data Pengerjaan</h4>

                        <label for="" class="form-label">Keterangan Teknisi</label>
                        <input type="text" class="form-control mb-3" readonly
                            value="{{ $pengaduan->keterangan_teknisi }}">

                        <label for="" class="form-label">Tanggal selesai</label>
                        <input type="text" class="form-control mb-3" readonly value="{{ $pengaduan->tanggal_selesai }}">

                        <label for="" class="form-label">Status</label>
                        <input type="text" class="form-control mb-3" readonly value="{{ $pengaduan->status }}">

                        <label for="" class="form-label">Teknisi</label>
                        <input type="text" class="form-control mb-3" readonly value="{{ $pengaduan->teknisi->nama }}">


                        <label for="" class="form-label">Foto</label>
                        @if ($pengaduan->foto != null)
                            <img src="{{ asset('storage') }}/{{ $item->foto }}" class="w-100 h-100" alt="">
                        @else
                            <div class="alert alert-danger">
                                Tidak ada foto
                            </div>
                        @endif --}}

                    </div>
                </div>
            </div>
        </div>
    @endsection
