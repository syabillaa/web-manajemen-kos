@extends('layouts.app')

@section('title', 'Kelola Pengumuman')

@section('content')
{{-- TODO modul D --}}
<x-halaman-header judul="Kelola Pengumuman" deskripsi="Buat, ubah, dan arsipkan pengumuman." />
<div class="container section-tipis">
    <x-kosong ikon="bi-megaphone" judul="Belum ada pengumuman yang ditampilkan." deskripsi="Daftar pengumuman akan muncul di sini untuk dikelola." />
</div>
@endsection
