<?php

namespace App\Http\Controllers;

class PengumumanController extends Controller
{
    /**
     * TODO modul D: lengkapi halaman pengumuman publik-internal (daftar pengumuman aktif).
     * Penanggung jawab: D.
     */
    public function index()
    {
        return view('umum.pengumuman.index', [
            'judul' => 'Pengumuman',
            'deskripsi' => 'Baca pengumuman terbaru dari pengelola.',
        ]);
    }
}
