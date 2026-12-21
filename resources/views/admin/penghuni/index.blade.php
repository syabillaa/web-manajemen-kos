@extends('layouts.app')

@section('title', 'Data Penghuni')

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
@endphp
<x-halaman-header judul="Data Penghuni" deskripsi="Daftar penghuni, kamar, dan status sewa." />
<div class="container section-tipis">
    @if ($passwordSementara)
        <div class="alert alert-warning py-3" role="status">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <div>
                    <div class="fw-bold">Password sementara berhasil dibuat</div>
                    <div class="small">Salin sekarang. Password ini hanya ditampilkan sekali.</div>
                </div>
                <code class="kode-password">{{ $passwordSementara }}</code>
            </div>
        </div>
    @endif

    <div class="kartu p-3 p-md-4 mb-4">
        <form method="GET" action="{{ route('admin.penghuni.index') }}" class="row g-3 align-items-end">
            <div class="col-md-7">
                <label class="form-label" for="cari">Cari penghuni</label>
                <input type="search" id="cari" name="q" value="{{ $cari }}" class="form-control" placeholder="Nama, email, no HP, identitas, atau kamar">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $item)
                        <option value="{{ $item }}" @selected($status === $item)>{{ $labelStatus[$item] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-kos w-100">Cari</button>
                @if ($cari !== '' || $status !== '')
                    <a href="{{ route('admin.penghuni.index') }}" class="btn btn-outline-kos" aria-label="Hapus filter">Reset</a>
                @endif
            </div>
        </form>
    </div>

    @if (auth()->user()->role === 'admin')
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.penghuni.create') }}" class="btn btn-kos">
                <i class="bi bi-person-plus me-2" aria-hidden="true"></i>Daftarkan Penyewa
            </a>
        </div>
    @endif

    @forelse ($penghunis as $penghuni)
        <div class="kartu overflow-hidden">
            <div class="table-responsive">
                <table class="table tabel-penghuni mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Penghuni</th>
                            <th scope="col">Kontak</th>
                            <th scope="col">Kamar</th>
                            <th scope="col">Mulai</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penghunis as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $item->nama }}</div>
                                    <div class="teks-redup small">{{ $item->no_identitas ?: 'Identitas belum diisi' }}</div>
                                </td>
                                <td>
                                    <div>{{ $item->user?->email }}</div>
                                    <div class="teks-redup small">{{ $item->user?->no_hp ?: '-' }}</div>
                                </td>
                                <td>Kamar {{ $item->kamar?->nomor }}</td>
                                <td>{{ $item->tgl_mulai?->format('d/m/Y') }}</td>
                                <td>Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</td>
                                <td>
                                    <span class="status-badge {{ $kelasStatus[$item->status] ?? '' }}">
                                        {{ $labelStatus[$item->status] ?? str_replace('_', ' ', $item->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="penghuni-aksi">
                                        <a href="{{ route('admin.penghuni.show', $item) }}" class="btn btn-outline-kos btn-sm">Detail</a>
                                        @if (auth()->user()->role === 'admin' && $item->status === 'menunggu_aktivasi')
                                            <form method="POST" action="{{ route('admin.penghuni.reset-password', $item) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-kos btn-sm">Reset password</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $penghunis->links('pagination::bootstrap-5') }}
        </div>
    @empty
        <x-kosong ikon="bi-people" judul="Belum ada penghuni yang cocok." deskripsi="Ubah kata kunci pencarian atau daftarkan penyewa baru." />
    @endforelse
</div>
@endsection
