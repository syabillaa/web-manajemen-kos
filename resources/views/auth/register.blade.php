@extends('layouts.app')

@section('title', 'Daftar')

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
                    <h3 class="mb-1">Daftar</h3>
                    <p class="teks-redup mb-4">Buat akun calon penyewa untuk mengajukan sewa.</p>

                    <form method="POST" action="{{ route('register.proses') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Nama lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="no_hp">No. HP</label>
                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="form-control @error('no_hp') is-invalid @enderror">
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Password (minimal 8 karakter)</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="password_confirmation">Ulangi password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-kos w-100">Daftar</button>
                    </form>

                    <p class="text-center mt-3 mb-0 small teks-redup">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
