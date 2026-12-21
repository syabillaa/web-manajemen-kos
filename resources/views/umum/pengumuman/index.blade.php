@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
{{-- TODO modul D --}}
<x-halaman-header judul="Pengumuman" deskripsi="Baca pengumuman terbaru dari pengelola." />
<div class="container section-tipis">
    <x-kosong ikon="bi-megaphone" judul="Belum ada pengumuman." deskripsi="Pengumuman terbaru dari pengelola kos akan ditampilkan di halaman ini." />
</div>
@endsection
