<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4c8dee, #ffffff);
            min-height: 100vh;
        }

        .login-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .2);
        }

        .left-panel {
            background: linear-gradient(180deg, #6197e7, #084298);
            color: #fff;
        }

        .left-panel img {
            max-width: 100%;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-login {
            border-radius: 10px;
            padding: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-9 col-md-10">
                <div class="card login-card border-0">
                    <div class="row g-0">

                        <!-- LEFT LOGO -->
                        <div
                            class="col-md-5 left-panel d-flex flex-column justify-content-center align-items-center p-5">
                            <img src="{{ asset('/assets/images/logo.png') }}" alt="Logo">
                            {{-- <h3 class="mt-4 fw-bold">ADMIN PANEL</h3>
                            <p class="text-center opacity-75">
                                Silakan login untuk mengakses dashboard admin
                            </p> --}}
                        </div>

                        <!-- RIGHT FORM -->
                        <div class="col-md-7 d-flex align-items-center">
                            <div class="p-5 w-100">
                                <h4 class="fw-bold mb-4 text-center"> Registrasi Sistem Pengaduan Troubleshooting
                                    ICT Politeknik Kampar</h4>

                                <form action="{{ url('/register') }}" method="POST">

                                    @csrf

                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                                            class="form-control @error('nama_lengkap')
                                            is-invalid
                                        @enderror"
                                            placeholder="Nama lengkap">
                                        @error('nama_lengkap')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" value="{{ old('username') }}"
                                            class="form-control @error('username')
                                            is-invalid
                                        @enderror"
                                            placeholder="username">
                                        @error('username')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="text" name="email" value="{{ old('email') }}"
                                            class="form-control @error('email')
                                            is-invalid
                                        @enderror"
                                            placeholder="email">
                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">NIP</label>
                                        <input type="text" name="nip" value="{{ old('nip') }}"
                                            class="form-control @error('nip')
                                            is-invalid
                                        @enderror"
                                            placeholder="nip">
                                        @error('nip')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Nomor HP</label>
                                        <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                                            class="form-control @error('no_hp')
                                            is-invalid
                                        @enderror"
                                            placeholder="No HP">
                                        @error('no_hp')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Unit Kerja</label>
                                        <input type="text" name="unit_kerja" value="{{ old('unit_kerja') }}"
                                            class="form-control @error('unit_kerja')
                                            is-invalid
                                        @enderror"
                                            placeholder="unit kerja">
                                        @error('unit_kerja')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password"
                                            class="form-control @error('password')
                                            is-invalid
                                        @enderror"
                                            placeholder="password">
                                        @error('password')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Konfirmasi Password</label>
                                        <input type="text" name="password_confirmation"
                                            class="form-control @error('password_confirmation')
                                            
                                        @enderror"
                                            placeholder="konfirmasi password">
                                        @error('password_confirmation')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="d-grid mt-4">
                                        <button type="submit" class="btn btn-primary btn-login">
                                            Register
                                        </button>
                                    </div>
                                    <a href="{{ url('/') }}" class="mt-2">Login</a>
                                </form>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
