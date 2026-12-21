@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="auth-halaman">
    <div class="auth-panel-foto">
        <div class="auth-copy">
            <h2>Nyaman. Aman. Strategis.</h2>
            <p>Satu tempat untuk mengelola hunian dan urusan kos Anda.</p>
        </div>
    </div>
    <div class="auth-panel-form">
        <div class="kartu auth-kartu">
            @include('partials.logo', ['kelasTambahan' => 'auth-plat', 'kelasGambar' => 'auth-logo'])
            <h3 class="mb-1">Masuk</h3>
            <p class="teks-redup auth-pengantar">Masuk untuk melihat dashboard kos Anda.</p>

            <form method="POST" action="{{ route('login.proses') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email atau No HP</label>
                    <input type="text" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com atau 08xxxxxxxxxx" autocomplete="username" required autofocus>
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
                <button type="submit" class="btn btn-kos w-100 btn-masuk-pasangan">Masuk</button>
            </form>

            <p class="text-center mb-0 small teks-redup auth-link">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
        </div>
    </div>
</div>
@endsection
