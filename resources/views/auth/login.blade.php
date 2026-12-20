@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="auth-halaman">
    <div class="container-fluid">
        <div class="row g-0 min-vh-100">
            <div class="col-lg-6 d-none d-lg-flex auth-foto align-items-end p-5">
                <div class="auth-copy">
                    <h2>Nyaman. <span class="sorot">Aman.</span> Strategis.</h2>
                    <p class="fs-5">Satu tempat untuk mengelola hunian dan urusan kos Anda.</p>
                </div>
            </div>
            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-lg-5">
                <div class="kartu auth-kartu">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Arunika Kost" class="auth-logo">
                    <h3 class="mb-1">Masuk</h3>
                    <p class="teks-redup mb-4">Masuk untuk melihat dashboard kos Anda.</p>

                    <form method="POST" action="{{ route('login.proses') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check mb-4">
                            <input type="checkbox" name="ingat" value="1" class="form-check-input" id="ingat" @checked(old('ingat'))>
                            <label class="form-check-label" for="ingat">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-kos w-100">Masuk</button>
                    </form>

                    <p class="text-center mt-3 mb-0 small teks-redup">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
