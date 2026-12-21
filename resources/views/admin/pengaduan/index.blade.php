@extends('layouts.app')

@section('title', 'Pengaduan')

@section('content')
@php
    $kelasStatus = [
        'diajukan' => 'status-dipesan',
        'diproses' => 'status-dipesan',
        'selesai' => 'status-tersedia',
    ];
@endphp
<x-halaman-header judul="Pengaduan" deskripsi="Tanggapi pengaduan dan laporan kerusakan." />
<div class="container section-tipis">
    <div class="kartu p-3 p-md-4 mb-4">
        <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="row g-3 align-items-end">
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
                    <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-outline-kos">Reset</a>
                @endif
            </div>
        </form>
    </div>

    @forelse ($pengaduans as $pengaduan)
        <div class="kartu overflow-hidden">
            <div class="table-responsive">
                <table class="table tabel-penghuni mb-0 align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Pengaduan</th>
                            <th scope="col">Pengirim</th>
                            <th scope="col">Diterima</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengaduans as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $item->judul }}</div>
                                    <div class="teks-redup small">{{ \Illuminate\Support\Str::limit($item->isi, 80) }}</div>
                                </td>
                                <td>
                                    <div>{{ $item->user?->name ?? '-' }}</div>
                                    <div class="teks-redup small">{{ $item->user?->email ?? '-' }}</div>
                                </td>
                                <td>{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="status-badge {{ $kelasStatus[$item->status] ?? '' }}">
                                        {{ $statuses[$item->status] ?? str_replace('_', ' ', $item->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.pengaduan.show', $item) }}" class="btn btn-outline-kos btn-sm">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $pengaduans->links('pagination::bootstrap-5') }}
        </div>
    @empty
        <x-kosong ikon="bi-chat-left-text" judul="Belum ada pengaduan yang cocok." deskripsi="Ubah filter status atau tunggu pengaduan baru dari penghuni." />
    @endforelse
</div>
@endsection
