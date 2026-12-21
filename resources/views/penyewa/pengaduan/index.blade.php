@extends('layouts.app')

@section('title', 'Pengaduan Saya')

@section('content')
@php
    $kelasStatus = [
        'diajukan' => 'status-dipesan',
        'diproses' => 'status-dipesan',
        'selesai' => 'status-tersedia',
    ];
@endphp
<x-halaman-header judul="Pengaduan Saya" deskripsi="Pantau pengaduan yang Anda kirim." />
<div class="container section-tipis">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('penyewa.pengaduan.create') }}" class="btn btn-kos">
            <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Buat Pengaduan
        </a>
    </div>

    <div class="kartu p-3 p-md-4 mb-4">
        <form method="GET" action="{{ route('penyewa.pengaduan.index') }}" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 d-flex gap-2">
                <button type="submit" class="btn btn-kos">Terapkan</button>
                @if ($status !== '')
                    <a href="{{ route('penyewa.pengaduan.index') }}" class="btn btn-outline-kos">Reset</a>
                @endif
            </div>
        </form>
    </div>

    @forelse ($pengaduans as $pengaduan)
        <div class="row g-3">
            <div class="col-12">
                <article class="kartu p-3 p-md-4 h-100">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-start justify-content-between gap-2">
                        <div>
                            <h2 class="h6 mb-1">{{ $pengaduan->judul }}</h2>
                            <p class="teks-redup small mb-0">Dikirim {{ $pengaduan->created_at?->format('d/m/Y H:i') }}</p>
                        </div>
                        <span class="status-badge {{ $kelasStatus[$pengaduan->status] ?? '' }} align-self-sm-start">
                            {{ $statuses[$pengaduan->status] ?? str_replace('_', ' ', $pengaduan->status) }}
                        </span>
                    </div>

                    <p class="mt-3 mb-2">{{ \Illuminate\Support\Str::limit($pengaduan->isi, 180) }}</p>

                    @if ($pengaduan->tanggapan)
                        <div class="border-start border-3 ps-3 mb-3">
                            <p class="fw-semibold small mb-1">Tanggapan pengelola</p>
                            <p class="small mb-0" style="white-space: pre-line">{{ \Illuminate\Support\Str::limit($pengaduan->tanggapan, 180) }}</p>
                        </div>
                    @endif

                    <a href="{{ route('penyewa.pengaduan.show', $pengaduan) }}" class="btn btn-outline-kos btn-sm">Lihat detail</a>
                </article>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $pengaduans->links('pagination::bootstrap-5') }}
        </div>
    @empty
        <x-kosong ikon="bi-chat-left-text" judul="Belum ada pengaduan yang cocok." deskripsi="Kirim pengaduan pertama Anda atau ubah filter status." />
    @endforelse
</div>
@endsection
