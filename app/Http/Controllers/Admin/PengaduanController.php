<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PengaduanController extends Controller
{
    /**
     * TODO modul D: lengkapi daftar pengaduan (tanggapi, ubah status, detail).
     * Penanggung jawab: D.
     */
    public function index()
    {
        return view('admin.pengaduan.index', [
            'judul' => 'Pengaduan',
            'deskripsi' => 'Tanggapi pengaduan dan laporan kerusakan.',
        ]);
    }
}
