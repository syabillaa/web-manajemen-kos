<?php

namespace App\Http\Controllers\Calon;

use App\Http\Controllers\Controller;

class PengajuanController extends Controller
{
    /**
     * TODO modul B: lengkapi daftar pengajuan milik calon penyewa (status, riwayat).
     * Penanggung jawab: B.
     */
    public function index()
    {
        return view('calon.pengajuan.index', [
            'judul' => 'Pengajuan Saya',
            'deskripsi' => 'Pantau status pengajuan sewa Anda.',
        ]);
    }

    /**
     * TODO modul B: lengkapi form ajukan sewa (pilih kamar, kirim pengajuan, validasi).
     * Penanggung jawab: B.
     */
    public function create()
    {
        return view('calon.pengajuan.create', [
            'judul' => 'Ajukan Sewa',
            'deskripsi' => 'Pilih kamar dan kirim pengajuan.',
        ]);
    }
}
