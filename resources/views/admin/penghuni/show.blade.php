@extends('layouts.app')

@section('title', 'Detail Penghuni')

@section('content')
@php
    $labelStatus = [
        'menunggu_aktivasi' => 'Menunggu aktivasi',
        'aktif' => 'Aktif',
        'selesai' => 'Selesai',
    ];
    $kelasStatus = [
        'menunggu_aktivasi' => 'status-dipesan',
        'aktif' => 'status-tersedia',
        'selesai' => 'status-terisi',
    ];
    $labelTagihan = [
        'belum_dibayar' => 'Belum dibayar',
        'menunggu_verifikasi' => 'Menunggu verifikasi',
        'terlambat' => 'Terlambat',
        'lunas' => 'Lunas',
    ];
    $tagihanTertunda = $tagihans->where('status', '!=', 'lunas')->isNotEmpty();
@endphp
<x-halaman-header judul="Detail Penghuni" deskripsi="Data penyewa, kamar, sewa, dan tagihan." />
<div class="container section-tipis">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="kartu p-3 p-md-4 h-100">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
                    <div>
                        <div class="fw-bold h4 mb-1">{{ $penghuni->nama }}</div>
                        <div class="teks-redup">{{ $penghuni->user?->email }}</div>
                    </div>
                    <span class="status-badge align-self-start {{ $kelasStatus[$penghuni->status] ?? '' }}">
                        {{ $labelStatus[$penghuni->status] ?? str_replace('_', ' ', $penghuni->status) }}
                    </span>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="detail-label">No HP</div>
                        <div class="detail-nilai">{{ $penghuni->user?->no_hp ?: '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">No Identitas</div>
                        <div class="detail-nilai">{{ $penghuni->no_identitas ?: '-' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="detail-label">Alamat Asal</div>
                        <div class="detail-nilai">{{ $penghuni->alamat_asal ?: '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Kontak Darurat</div>
                        <div class="detail-nilai">{{ $penghuni->kontak_darurat ?: '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Kamar</div>
                        <div class="detail-nilai">Kamar {{ $penghuni->kamar?->nomor }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Tanggal Mulai</div>
                        <div class="detail-nilai">{{ $penghuni->tgl_mulai?->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Tanggal Selesai</div>
                        <div class="detail-nilai">{{ $penghuni->tgl_selesai?->format('d/m/Y') ?: '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Harga Sewa</div>
                        <div class="detail-nilai">Rp {{ number_format($penghuni->harga_sewa, 0, ',', '.') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Status Akun</div>
                        <div class="detail-nilai">{{ $penghuni->user?->status_akun === 'aktif' ? 'Aktif' : 'Nonaktif' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="kartu p-3 p-md-4 h-100">
                <h2 class="h5 mb-3">Tagihan</h2>
                @forelse ($tagihans as $tagihan)
                    <div class="tagihan-penghuni-row">
                        <div>
                            <div class="fw-semibold">{{ $tagihan->nomor }}</div>
                            <div class="teks-redup small">{{ $tagihan->jenis }} · {{ $tagihan->periode }}</div>
                        </div>
                        <div class="text-end">
                            <div>Rp {{ number_format($tagihan->total, 0, ',', '.') }}</div>
                            <div class="small">{{ $labelTagihan[$tagihan->status] ?? $tagihan->status }}</div>
                        </div>
                    </div>
                @empty
                    <p class="teks-redup mb-0">Belum ada tagihan.</p>
                @endforelse
            </div>
        </div>
    </div>

    @if (auth()->user()->role === 'admin')
        <div class="kartu p-3 p-md-4 mt-4">
            <h2 class="h5 mb-3">Aksi Penghuni</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.penghuni.index') }}" class="btn btn-outline-kos">Kembali</a>
                @if ($penghuni->status === 'menunggu_aktivasi')
                    <form method="POST" action="{{ route('admin.penghuni.reset-password', $penghuni) }}">
                        @csrf
                        <button type="submit" class="btn btn-kos">Reset Password Sementara</button>
                    </form>
                @endif
            </div>

            @if ($penghuni->status === 'aktif')
                @if ($tagihanTertunda)
                    <div class="alert alert-warning mt-4 mb-3" role="status">Tagihan masih ada yang belum lunas. Selesaikan terlebih dahulu sebelum mengakhiri sewa.</div>
                @endif
                <form method="POST" action="{{ route('admin.penghuni.akhiri', $penghuni) }}" class="row g-3 align-items-end mt-2">
                    @csrf
                    <div class="col-sm-6 col-lg-4">
                        <label class="form-label" for="tgl_selesai">Tanggal Selesai</label>
                        <input type="date" id="tgl_selesai" name="tgl_selesai" min="{{ $penghuni->tgl_mulai?->toDateString() }}" class="form-control" required>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <button type="submit" class="btn btn-kos">Akhiri Sewa</button>
                    </div>
                </form>
            @endif
        </div>
    @else
        <div class="mt-4">
            <a href="{{ route('admin.penghuni.index') }}" class="btn btn-outline-kos">Kembali ke Daftar</a>
        </div>
    @endif
</div>
@endsection
