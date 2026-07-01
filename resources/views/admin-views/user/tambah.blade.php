@extends('admin-views.layout')

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Tambah User</div>
                <div class="card-body">

                    <form action="{{ url('/admin/users/tambah') }}" method="POST">

                        @csrf

                        <label for="">Nama Lengkap</label>
                        <input type="text"
                            class="form-control mb-3 @error('nama_lengkap')
                            is-invalid
                        @enderror"
                            name="nama_lengkap" value="{{ old('nama_lengkap') }}">

                        @error('nama_lengkap')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <label for="">Username</label>
                        <input type="text"
                            class="form-control mb-3 @error('username')
                            is-invalid
                        @enderror"
                            name="username">
                        @error('username')
                            <div class="invalid-feedback" value="{{ old('username') }}">
                                {{ $message }}
                            </div>
                        @enderror

                        <label for="">Email</label>
                        <input type="text"
                            class="form-control mb-3 @error('email')
                            is-invalid
                        @enderror"
                            name="email">

                        @error('email')
                            <div class="invalid-feedback" value="{{ old('email') }}">
                                {{ $message }}
                            </div>
                        @enderror

                        <label for="">NIP</label>
                        <input type="text"
                            class="form-control mb-3 @error('nip')
                            is-invalid
                        @enderror"
                            name="nip">
                        @error('nip')
                            <div class="invalid-feedback" value="{{ old('nip') }}">
                                {{ $message }}
                            </div>
                        @enderror

                        <label for="">Unit Kerja</label>
                        <input type="text"
                            class="form-control mb-3 @error('unit_kerja')
                            is-invalid
                        @enderror"
                            name="unit_kerja">
                        @error('unit_kerja')
                            <div class="invalid-feedback" value="{{ old('unit_kerja') }}">
                                {{ $message }}
                            </div>
                        @enderror

                        <label for="">Nomor HP</label>
                        <input type="text"
                            class="form-control mb-3 @error('no_hp')
                            is-invalid
                        @enderror"
                            name="no_hp">
                        @error('unit_kerja')
                            <div class="invalid-feedback" value="{{ old('no_hp') }}">
                                {{ $message }}
                            </div>
                        @enderror

                        <label for="">Role</label>
                        <select
                            class="form-select mb-3 @error('role_id')
                            is-invalid
                        @enderror"
                            name="role_id" id="">
                            <option>Pilih</option>
                            <option value="1">Admin</option>
                            <option value="3">Teknisi</option>
                            <option value="2">User</option>
                        </select>

                        @error('role_id')
                            <div class="invalid-feedback" value="{{ old('role_id') }}">
                                {{ $message }}
                            </div>
                        @enderror

                        <label for="">Password</label>
                        <input type="password"
                            class="form-control mb-3 @error('password')
                            is-invalid
                        @enderror"
                            name="password">

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <label for="">Konfirmasi Password</label>
                        <input type="password"
                            class="form-control mb-3 @error('password')
                            is-invalid
                        @enderror"
                            name="password_confirmation">
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <button class="btn btn-sm btn-success">Tambah</button>

                    </form>
                </div>
            </div>


        </div>
    </div>
@endsection
