@extends('layouts.app')

@section('title', 'Buat Password Baru')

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
            <h3 class="mb-1">Buat Password Baru</h3>
            <p class="teks-redup auth-pengantar">Akun Anda dibuat oleh admin. Buat password baru untuk mulai memakai sistem.</p>

            <form method="POST" action="{{ route('aktivasi.simpan') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="password">Password baru</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autofocus>
                    <div class="form-text">Minimal 8 karakter.</div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password_confirmation">Ulangi password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-kos w-100 btn-masuk-pasangan">Aktifkan Akun</button>
            </form>
        </div>
    </div>
</div>
@endsection
