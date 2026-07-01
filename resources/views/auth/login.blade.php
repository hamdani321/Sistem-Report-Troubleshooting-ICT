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
                                <h4 class="fw-bold mb-4 text-center">Selamat Datang Di Sistem Pengaduan Troubleshooting
                                    ICT Politeknik Kampar</h4>

                                @if (session('message'))
                                    <div class="alert alert-success">
                                        {{ session('message') }}
                                    </div>
                                @endif

                                @if (session('error-message'))
                                    <div class="alert alert-danger">
                                        {{ session('error-message') }}
                                    </div>
                                @endif
                                <form action="{{ route('auth.login') }}" method="POST">
                                    {{-- <form action="{{ route('login') }}" method="POST"> --}}

                                    @csrf

                                    <x-input-error :messages="$errors->get('username')" class="mt-2" />

                                    <!-- Email Address -->
                                    <div>
                                        <x-input-label for="username" :value="__('Username')" />
                                        <x-text-input id="username" class="form-control" type="text" name="username"
                                            :value="old('username')" required autofocus autocomplete="username" />
                                    </div>

                                    <!-- Password -->
                                    <div class="mt-4">
                                        <x-input-label for="password" :value="__('Password')" />

                                        <x-text-input id="password" class="form-control" type="password"
                                            name="password" required autocomplete="current-password" />

                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    </div>

                                    {{-- <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" class="form-control"
                                            placeholder="Masukkan username">

                                        @if (session('username'))
                                            <div class="alert alert-danger">
                                                {{ session('username') }}
                                            </div>
                                        @endif

                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control"
                                            placeholder="Masukkan password">
                                    </div> --}}

                                    <div class="d-grid mt-4">
                                        <button type="submit" class="btn btn-primary btn-login">
                                            Login
                                        </button>
                                    </div>
                                    <a href="{{ url('/registrasi') }}" class="mt-2">Belum punya akun!</a>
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


{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}
