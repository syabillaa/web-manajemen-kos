<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class KosController extends Controller
{
    /**
     * TODO modul B: lengkapi halaman info kos (tampil/edit profil kos, foto, fasilitas, kontak).
     * Penanggung jawab: B.
     */
    public function edit()
    {
        return view('admin.info-kos.edit', [
            'judul' => 'Info Kos',
            'deskripsi' => 'Kelola profil, foto, dan fasilitas kos.',
        ]);
    }
}
