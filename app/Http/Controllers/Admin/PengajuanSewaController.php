<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PengajuanSewaController extends Controller
{
    /**
     * TODO modul B: lengkapi daftar pengajuan sewa untuk admin (pantau status, detail).
     * Penanggung jawab: B.
     */
    public function index()
    {
        return view('admin.pengajuan.index', [
            'judul' => 'Pengajuan Sewa',
            'deskripsi' => 'Pantau pengajuan sewa dari calon penyewa.',
        ]);
    }
}
