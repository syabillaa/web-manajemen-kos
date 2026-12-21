@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
@php
    $labelStatus = $statuses[$pengaduan->status] ?? str_replace('_', ' ', $pengaduan->status);
@endphp
<x-halaman-header judul="Detail Pengaduan" deskripsi="Baca pengaduan, beri tanggapan, dan perbarui statusnya." />
<div class="container section-tipis">
    <div class="row g-4">
        <div class="col-lg-8">
            <article class="kartu p-3 p-md-4">
                <div class="d-flex flex-column flex-sm-row align-items-sm-start justify-content-between gap-2 mb-3">
                    <h2 class="h5 mb-0">{{ $pengaduan->judul }}</h2>
                    <span class="status-badge status-dipesan align-self-sm-start">{{ $labelStatus }}</span>
                </div>
                <p class="teks-redup small mb-3">
                    Dikirim oleh {{ $pengaduan->user?->name ?? '-' }} · {{ $pengaduan->created_at?->format('d/m/Y H:i') }}
                </p>
                <p class="mb-3" style="white-space: pre-line">{{ $pengaduan->isi }}</p>

                @if ($pengaduan->foto)
                    <div class="mt-3">
                        <p class="fw-semibold small mb-2">Foto pengaduan</p>
                        <img src="{{ $pengaduan->foto_url }}" class="img-fluid rounded w-auto" style="max-height: 360px;" alt="Foto pengaduan {{ $pengaduan->judul }}">
                    </div>
                @endif

                @if ($pengaduan->tanggapan)
                    <div class="mt-4 border-top pt-3">
                        <p class="fw-semibold mb-2">Tanggapan pengelola</p>
                        <p class="mb-1" style="white-space: pre-line">{{ $pengaduan->tanggapan }}</p>
                        <p class="teks-redup small mb-0">
                            {{ $pengaduan->penanggapi?->name ?? 'Pengelola' }} · {{ $pengaduan->tgl_tanggapan?->format('d/m/Y H:i') }}
                        </p>
                    </div>
                @endif
            </article>
        </div>

        <div class="col-lg-4">
            <form method="POST" action="{{ route('admin.pengaduan.update', $pengaduan) }}" class="kartu p-3 p-md-4">
                @csrf
                @method('PUT')

                <h2 class="h6 mb-3">Tindak lanjut</h2>

                <div class="mb-3">
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach ($statuses as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(old('status', $pengaduan->status) === $nilai)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="tanggapan">Tanggapan</label>
                    <textarea id="tanggapan" name="tanggapan" rows="5" class="form-control @error('tanggapan') is-invalid @enderror" placeholder="Tulis tanggapan untuk penghuni">{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
                    @error('tanggapan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    <button type="submit" class="btn btn-kos">Simpan</button>
                    <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-outline-kos">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
