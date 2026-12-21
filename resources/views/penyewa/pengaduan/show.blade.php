@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
@php
    $labelStatus = $statuses[$pengaduan->status] ?? str_replace('_', ' ', $pengaduan->status);
@endphp
<x-halaman-header judul="Detail Pengaduan" deskripsi="Lihat status dan tanggapan atas pengaduan Anda." />
<div class="container section-tipis">
    <article class="kartu p-3 p-md-4">
        <div class="d-flex flex-column flex-sm-row align-items-sm-start justify-content-between gap-2 mb-3">
            <h2 class="h5 mb-0">{{ $pengaduan->judul }}</h2>
            <span class="status-badge status-dipesan align-self-sm-start">{{ $labelStatus }}</span>
        </div>
        <p class="teks-redup small mb-3">Dikirim {{ $pengaduan->created_at?->format('d/m/Y H:i') }}</p>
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
                <p class="teks-redup small mb-0">{{ $pengaduan->tgl_tanggapan?->format('d/m/Y H:i') }}</p>
            </div>
        @else
            <div class="mt-4 border-top pt-3">
                <p class="teks-redup mb-0">Pengelola belum memberikan tanggapan.</p>
            </div>
        @endif

        <div class="mt-4">
            <a href="{{ route('penyewa.pengaduan.index') }}" class="btn btn-outline-kos">Kembali ke daftar</a>
        </div>
    </article>
</div>
@endsection
