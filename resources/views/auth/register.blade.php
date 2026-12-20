@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="auth-halaman auth-halaman--daftar">
    <div class="auth-panel-foto">
        <div class="auth-copy">
            <h2>Nyaman. Aman. Strategis.</h2>
            <p>Satu tempat untuk mengelola hunian dan urusan kos Anda.</p>
        </div>
    </div>
    <div class="auth-panel-form">
        <div class="kartu auth-kartu">
            @include('partials.logo', ['kelasTambahan' => 'auth-plat', 'kelasGambar' => 'auth-logo'])
            <h3 class="mb-1">Daftar</h3>
            <p class="teks-redup auth-pengantar">Buat akun calon penyewa untuk mengajukan sewa.</p>

            <form method="POST" action="{{ route('register.proses') }}">
                @csrf
                <div class="row gx-3 gy-0 auth-grid">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label" for="name">Nama lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="form-label" for="no_hp">No. HP</label>
                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="form-control @error('no_hp') is-invalid @enderror">
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            <div class="form-text">Minimal 8 karakter.</div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-4">
                            <label class="form-label" for="password_confirmation">Ulangi password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-kos w-100 btn-daftar-pasangan">Daftar</button>
            </form>

            <p class="text-center mb-0 small teks-redup auth-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </div>
</div>
@endsection
