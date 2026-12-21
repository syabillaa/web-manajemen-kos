@extends('layouts.app')

@section('title', 'Tagihan Saya')

@section('content')
{{-- TODO modul C --}}
<x-halaman-header judul="Tagihan Saya" deskripsi="Lihat tagihan, unggah bukti, dan riwayat pembayaran." />
<div class="container section-tipis">
    <x-kosong ikon="bi-wallet2" judul="Belum ada tagihan yang ditampilkan." deskripsi="Tagihan dan riwayat pembayaran Anda akan muncul di halaman ini." />
</div>
@endsection
