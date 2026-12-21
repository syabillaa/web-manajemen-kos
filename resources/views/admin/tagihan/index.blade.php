@extends('layouts.app')

@section('title', 'Tagihan dan Pembayaran')

@section('content')
{{-- TODO modul C --}}
<x-halaman-header judul="Tagihan dan Pembayaran" deskripsi="Kelola tagihan, verifikasi bukti, dan riwayat pembayaran." />
<div class="container section-tipis">
    <x-kosong ikon="bi-receipt" judul="Belum ada tagihan yang ditampilkan." deskripsi="Daftar tagihan dan verifikasi pembayaran akan muncul di halaman ini." />
</div>
@endsection
