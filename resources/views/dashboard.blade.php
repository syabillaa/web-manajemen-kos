@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $sapaan = [
        'pemilik' => 'Pantau kamar, pembayaran, dan pengajuan sewa dari sini.',
        'admin' => 'Kelola kamar, penghuni, tagihan, dan pengaduan hari ini.',
        'penyewa' => 'Lihat tagihan, kirim pengaduan, dan baca pengumuman.',
        'calon_penyewa' => 'Pilih kamar yang tersedia dan ajukan sewa.',
    ][$user->role] ?? '';

    $ikonStat = [
        'Total kamar' => 'bi-door-open',
        'Kamar tersedia' => 'bi-check-circle',
        'Kamar terisi' => 'bi-person-bounding-box',
        'Penghuni aktif' => 'bi-people',
        'Tagihan belum dibayar' => 'bi-receipt',
        'Menunggu verifikasi' => 'bi-hourglass-split',
        'Pengaduan baru' => 'bi-chat-left-text',
        'Pengajuan sewa menunggu' => 'bi-file-earmark-check',
    ];
@endphp

<section class="banner-dashboard">
    <div class="container">
        <h1 class="reveal">Halo, {{ $user->name }}</h1>
        <p class="reveal" data-delay="90">{{ $sapaan }}</p>
    </div>
</section>

<div class="container section-tipis">
    @if ($stat)
        <div class="row g-4">
            @foreach ($stat as $label => $nilai)
                <div class="col-6 col-lg-3">
                    <article class="kartu kartu-hover h-100 p-4 reveal" data-delay="{{ $loop->index % 4 * 80 }}">
                        <div class="stat-ikon"><i class="bi {{ $ikonStat[$label] ?? 'bi-circle' }}" aria-hidden="true"></i></div>
                        <div class="teks-redup small">{{ $label }}</div>
                        <div class="stat-angka mt-2" data-count="{{ $nilai }}">{{ $nilai }}</div>
                    </article>
                </div>
            @endforeach
        </div>
    @elseif ($user->role === 'penyewa')
        <div class="row g-4">
            <div class="col-md-6">
                <article class="kartu kartu-hover h-100 p-4 reveal">
                    <div class="stat-ikon"><i class="bi bi-door-open" aria-hidden="true"></i></div>
                    <div class="teks-redup small">Kamar saya</div>
                    @if ($penghuni)
                        <div class="stat-angka mt-2">Kamar {{ $penghuni->kamar_nomor }}</div>
                        <p class="teks-redup mb-0">Sewa mulai {{ \Carbon\Carbon::parse($penghuni->tgl_mulai)->format('d/m/Y') }}</p>
                    @else
                        <p class="teks-redup mt-3 mb-0">Data kamar belum tersedia.</p>
                    @endif
                </article>
            </div>
            <div class="col-md-6">
                <article class="kartu kartu-hover h-100 p-4 reveal" data-delay="100">
                    <div class="stat-ikon"><i class="bi bi-receipt" aria-hidden="true"></i></div>
                    <div class="teks-redup small">Tagihan aktif</div>
                    @if ($tagihan)
                        <div class="stat-angka mt-2">Rp <span data-count="{{ $tagihan->total }}">{{ number_format($tagihan->total, 0, ',', '.') }}</span></div>
                        <p class="teks-redup mb-1">{{ $tagihan->nomor }} · jatuh tempo {{ \Carbon\Carbon::parse($tagihan->jatuh_tempo)->format('d/m/Y') }}</p>
                        <span class="status-badge status-dipesan">{{ str_replace('_', ' ', $tagihan->status) }}</span>
                    @else
                        <p class="teks-redup mt-3 mb-0">Belum ada tagihan aktif.</p>
                    @endif
                </article>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <article class="kartu kartu-hover h-100 p-4 reveal">
                    <div class="stat-ikon"><i class="bi bi-file-earmark-check" aria-hidden="true"></i></div>
                    <div class="teks-redup small">Pengajuan sewa terakhir</div>
                    @if ($pengajuan)
                        <div class="stat-angka mt-2">Kamar {{ $pengajuan->kamar_nomor }}</div>
                        <span class="status-badge status-dipesan">{{ ucfirst($pengajuan->status) }}</span>
                        @if ($pengajuan->alasan_penolakan)
                            <p class="mb-0 mt-3">Alasan penolakan: {{ $pengajuan->alasan_penolakan }}</p>
                        @endif
                    @else
                        <p class="teks-redup mt-3">Kamu belum mengajukan sewa.</p>
                        <a href="{{ route('home') }}#kamar" class="btn btn-kos">Lihat kamar tersedia</a>
                    @endif
                </article>
            </div>
        </div>
    @endif
</div>
@endsection
