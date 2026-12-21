@extends('layouts.app')

@section('title', 'Daftarkan Penyewa')

@section('content')
<x-halaman-header judul="Daftarkan Penyewa" deskripsi="Lengkapi data penyewa, kamar, dan sewa. Password sementara dibuat otomatis." />
<div class="container section-tipis">
    <div class="kartu p-3 p-md-4">
        @if ($kamars->isEmpty())
            <x-kosong ikon="bi-door-open" judul="Belum ada kamar tersedia." deskripsi="Tambahkan atau kosongkan kamar terlebih dahulu sebelum mendaftarkan penyewa." />
        @else
            <form method="POST" action="{{ route('admin.penghuni.store') }}" class="row g-3">
                @csrf

                <div class="col-md-6">
                    <label class="form-label" for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" required autocomplete="name">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label" for="no_hp">No HP</label>
                    <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="form-control @error('no_hp') is-invalid @enderror" required autocomplete="tel">
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="no_identitas">No Identitas</label>
                    <input type="text" id="no_identitas" name="no_identitas" value="{{ old('no_identitas') }}" class="form-control @error('no_identitas') is-invalid @enderror" required maxlength="50">
                    @error('no_identitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="kontak_darurat">Kontak Darurat</label>
                    <input type="text" id="kontak_darurat" name="kontak_darurat" value="{{ old('kontak_darurat') }}" class="form-control @error('kontak_darurat') is-invalid @enderror" required maxlength="100" placeholder="Nama dan no HP">
                    @error('kontak_darurat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label" for="alamat_asal">Alamat Asal</label>
                    <textarea id="alamat_asal" name="alamat_asal" rows="3" class="form-control @error('alamat_asal') is-invalid @enderror" required>{{ old('alamat_asal') }}</textarea>
                    @error('alamat_asal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="kamar_id">Kamar Tersedia</label>
                    <select id="kamar_id" name="kamar_id" class="form-select @error('kamar_id') is-invalid @enderror" required>
                        <option value="">Pilih kamar</option>
                        @foreach ($kamars as $kamar)
                            <option value="{{ $kamar->id }}" @selected(old('kamar_id') == $kamar->id)>Kamar {{ $kamar->nomor }}</option>
                        @endforeach
                    </select>
                    @error('kamar_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="tgl_mulai">Tanggal Mulai</label>
                    <input type="date" id="tgl_mulai" name="tgl_mulai" value="{{ old('tgl_mulai') }}" class="form-control @error('tgl_mulai') is-invalid @enderror" required>
                    @error('tgl_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="harga_sewa">Harga Sewa</label>
                    <input type="number" id="harga_sewa" name="harga_sewa" value="{{ old('harga_sewa') }}" class="form-control @error('harga_sewa') is-invalid @enderror" min="1" step="1" required>
                    @error('harga_sewa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 penghuni-form-aksi">
                    <button type="submit" class="btn btn-kos">Daftarkan Penyewa</button>
                    <a href="{{ route('admin.penghuni.index') }}" class="btn btn-outline-kos">Batal</a>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
