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

        @if ($perluTindakan)
            <div class="mt-5">
                <h2 class="h4 mb-3">Perlu tindakan</h2>
                <div class="row g-3">
                    @foreach ($perluTindakan as $item)
                        <div class="col-md-4">
                            <div class="kartu p-3 d-flex align-items-center gap-3 h-100">
                                <div class="stat-ikon flex-shrink-0"><i class="bi {{ $item['ikon'] }}" aria-hidden="true"></i></div>
                                <div>
                                    <div class="fw-semibold">{{ $item['nilai'] }}</div>
                                    <div class="teks-redup small">{{ $item['label'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-5">
            <h2 class="h4 mb-3">Pengumuman terbaru</h2>
            @forelse ($pengumumans as $item)
                <article class="kartu p-3 mb-3">
                    <div class="d-flex justify-content-between gap-3 align-items-start">
                        <div>
                            <div class="fw-semibold">{{ $item->judul }}</div>
                            <p class="teks-redup small mb-0 mt-1">{{ \Illuminate\Support\Str::limit($item->isi, 120) }}</p>
                        </div>
                        @if ($item->penting)
                            <span class="status-badge status-dipesan">Penting</span>
                        @endif
                    </div>
                </article>
            @empty
                <div class="kartu p-4">
                    <p class="teks-redup mb-0">Belum ada pengumuman.</p>
                </div>
            @endforelse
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
            <div class="col-12">
                <article class="kartu p-4 reveal">
                    <div class="stat-ikon"><i class="bi bi-chat-left-text" aria-hidden="true"></i></div>
                    <div class="teks-redup small">Pengaduan terakhir</div>
                    @if ($pengaduan)
                        <p class="fw-semibold mb-1 mt-2">{{ $pengaduan->judul }}</p>
                        <span class="status-badge status-dipesan">{{ str_replace('_', ' ', $pengaduan->status) }}</span>
                    @else
                        <p class="teks-redup mt-3 mb-0">Belum ada pengaduan.</p>
                    @endif
                </article>
            </div>
        </div>

        <div class="mt-5">
            <h2 class="h4 mb-3">Pengumuman terbaru</h2>
            @forelse ($pengumumans as $item)
                <article class="kartu p-3 mb-3">
                    <div class="d-flex justify-content-between gap-3 align-items-start">
                        <div>
                            <div class="fw-semibold">{{ $item->judul }}</div>
                            <p class="teks-redup small mb-0 mt-1">{{ \Illuminate\Support\Str::limit($item->isi, 120) }}</p>
                        </div>
                        @if ($item->penting)
                            <span class="status-badge status-dipesan">Penting</span>
                        @endif
                    </div>
                </article>
            @empty
                <div class="kartu p-4">
                    <p class="teks-redup mb-0">Belum ada pengumuman aktif.</p>
                </div>
            @endforelse
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <article class="kartu kartu-hover h-100 p-4 reveal">
                    <div class="stat-ikon"><i class="bi bi-file-earmark-check" aria-hidden="true"></i></div>
                    <div class="teks-redup small">Pengajuan sewa terakhir</div>
                    @if ($pengajuan)
                        <div class="stat-angka mt-2">Kamar {{ $pengajuan->kamar_nomor }}</div>
                        <span class="status-badge status-dipesan">{{ str_replace('_', ' ', $pengajuan->status) }}</span>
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

    <div class="mt-5">
        <h2 class="h4 mb-3">Pintasan</h2>
        <div class="row g-3">
            @foreach ($pintasan as $item)
                <div class="col-md-6 col-lg-4">
                    @if (data_get($item, 'tersedia'))
                        <a href="{{ data_get($item, 'url', route('dashboard')) }}" class="kartu kartu-hover p-4 h-100 d-block text-decoration-none">
                            <div class="d-flex gap-3">
                                <div class="stat-ikon flex-shrink-0"><i class="bi {{ data_get($item, 'ikon', 'bi-circle') }}" aria-hidden="true"></i></div>
                                <div>
                                    <div class="fw-semibold">{{ data_get($item, 'label') }}</div>
                                    <div class="teks-redup small mt-1">{{ data_get($item, 'deskripsi') }}</div>
                                </div>
                            </div>
                        </a>
                    @else
                        <div class="kartu p-4 h-100" aria-disabled="true" style="opacity:.72;">
                            <div class="d-flex gap-3">
                                <div class="stat-ikon flex-shrink-0"><i class="bi {{ data_get($item, 'ikon', 'bi-circle') }}" aria-hidden="true"></i></div>
                                <div>
                                    <div class="fw-semibold">{{ data_get($item, 'label') }}</div>
                                    <div class="teks-redup small mt-1">{{ data_get($item, 'deskripsi') }}</div>
                                    <span class="status-badge mt-2">Segera hadir</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
