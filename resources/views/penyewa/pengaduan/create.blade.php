@extends('layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')
<x-halaman-header judul="Buat Pengaduan" deskripsi="Laporkan keluhan atau kerusakan." />
<div class="container section-tipis">
    <div class="kartu p-3 p-md-4">
        <form method="POST" action="{{ route('penyewa.pengaduan.store') }}" enctype="multipart/form-data" class="row g-3">
            @csrf

            <div class="col-12">
                <label class="form-label" for="judul">Judul</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}" class="form-control @error('judul') is-invalid @enderror" maxlength="150" required placeholder="Contoh: Kran air kamar bocor">
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label" for="isi">Isi Pengaduan</label>
                <textarea id="isi" name="isi" rows="6" class="form-control @error('isi') is-invalid @enderror" maxlength="5000" required placeholder="Jelaskan keluhan atau kerusakan yang Anda alami">{{ old('isi') }}</textarea>
                @error('isi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label" for="foto">Foto <span class="teks-redup">(opsional)</span></label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png" class="form-control @error('foto') is-invalid @enderror">
                <div class="form-text">Format JPG atau PNG, maksimal 2 MB.</div>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 penghuni-form-aksi">
                <button type="submit" class="btn btn-kos">Kirim Pengaduan</button>
                <a href="{{ route('penyewa.pengaduan.index') }}" class="btn btn-outline-kos">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
