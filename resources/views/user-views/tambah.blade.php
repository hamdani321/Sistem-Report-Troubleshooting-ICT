@extends('user-views.layout')

@section('content')
    <div class="row">
        <div class="col-md-6">

            <div class="card">
                <div class="card-header">
                    <h4>Tambah Pengaduan Pegawai</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="alert alert-primary">
                            <div class="media align-items-center">
                                <i class="ti ti-info-circle h2 f-w-400 mb-0"></i>
                                <div class="media-body ms-3"> Pengaduan segera ditindak lanjuti. </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="exampleInputPassword1">Perihal <span
                                    class="text-danger">*</span></label>
                            <input type="text" value="{{ old('subjek') }}" name="subjek"
                                class="form-control @error('subjek')
                                is-invalid
                            @enderror"
                                id="exampleInputPassword1" placeholder="Perihal">

                            @error('subjek')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="exampleInputPassword1">Kategori Masalah <span
                                    class="text-danger">*</span></label>
                            <select name="kategori"
                                class="form-select @error('kategori')
                                is-invalid
                            @enderror"
                                id="">
                                <option>Pilih</option>

                                <option value="Software" @selected(old('kategori') == 'Software')>Software</option>
                                <option value="Jaringan" @selected(old('kategori') == 'Jaringan')>Jaringan</option>
                            </select>
                            @error('kategori')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror

                        </div>

                        <div class="form-group">
                            <label class="form-label" for="exampleSelect1">Prioritas <span
                                    class="text-danger">*</span></label>
                            <select
                                class="form-select @error('prioritas')
                                is-invalid
                            @enderror"
                                name="prioritas" id="exampleSelect1">
                                <option>Pilih</option>
                                <option value="Low" @selected(old('prioritas') == 'Low')>Low</option>
                                <option value="Medium" @selected(old('prioritas') == 'Medium')>Medium</option>
                                <option value="High" @selected(old('prioritas') == 'High')>High</option>
                            </select>
                            @error('prioritas')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="exampleTextarea">Keterangan <span
                                    class="text-danger">*</span></label>
                            <textarea
                                class="form-control @error('keterangan')
                                is-invalid
                            @enderror"
                                name="keterangan" id="exampleTextarea" rows="3">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="exampleTextarea">Foto</label>
                            <input type="file"
                                class="form-control @error('foto')
                                is-invalid
                            @enderror"
                                name="foto" accept="image/*" capture="camera">
                            @error('foto')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="button" class="btn btn-secondary me-3" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>

                    </form>
                </div>
            </div>

            {{-- <div class="modal-footer">
                    
                </div> --}}

        </div>
    </div>
@endsection
