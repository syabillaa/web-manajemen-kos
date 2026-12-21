<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class KamarController extends Controller
{
    /**
     * TODO modul B: lengkapi daftar kamar (tabel, filter, status, aksi edit/hapus).
     * Penanggung jawab: B.
     */
    public function index()
    {
        return view('admin.kamar.index', [
            'judul' => 'Kelola Kamar',
            'deskripsi' => 'Daftar kamar, harga, fasilitas, dan status.',
        ]);
    }

    /**
     * TODO modul B: lengkapi form tambah kamar (validasi, upload foto, simpan data).
     * Penanggung jawab: B.
     */
    public function create()
    {
        return view('admin.kamar.create', [
            'judul' => 'Tambah Kamar',
            'deskripsi' => 'Tambah kamar baru.',
        ]);
    }
}
