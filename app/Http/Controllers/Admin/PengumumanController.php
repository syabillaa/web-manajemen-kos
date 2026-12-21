<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PengumumanController extends Controller
{
    /**
     * TODO modul D: lengkapi kelola pengumuman (daftar, ubah, arsipkan).
     * Penanggung jawab: D.
     */
    public function index()
    {
        return view('admin.pengumuman.index', [
            'judul' => 'Kelola Pengumuman',
            'deskripsi' => 'Buat, ubah, dan arsipkan pengumuman.',
        ]);
    }

    /**
     * TODO modul D: lengkapi form buat pengumuman (judul, isi, jadwal tayang).
     * Penanggung jawab: D.
     */
    public function create()
    {
        return view('admin.pengumuman.create', [
            'judul' => 'Buat Pengumuman',
            'deskripsi' => 'Tulis pengumuman untuk penghuni.',
        ]);
    }
}
