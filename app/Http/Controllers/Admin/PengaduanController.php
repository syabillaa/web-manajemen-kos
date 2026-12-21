<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TanggapiPengaduanRequest;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    private const STATUSES = [
        'diajukan' => 'Baru',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
    ];

    public function index(Request $request)
    {
        $status = (string) $request->query('status', '');

        if (! array_key_exists($status, self::STATUSES)) {
            $status = '';
        }

        $pengaduans = Pengaduan::with('user')
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statuses = self::STATUSES;

        return view('admin.pengaduan.index', compact('pengaduans', 'status', 'statuses'));
    }

    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load(['user', 'penanggapi']);
        $statuses = self::STATUSES;

        return view('admin.pengaduan.show', compact('pengaduan', 'statuses'));
    }

    public function update(TanggapiPengaduanRequest $request, Pengaduan $pengaduan)
    {
        $data = $request->validated();

        if (filled($data['tanggapan'] ?? null)) {
            $data['ditanggapi_oleh'] = $request->user()->id;
            $data['tgl_tanggapan'] = now();
        } else {
            unset($data['tanggapan']);
        }

        $pengaduan->update($data);

        return redirect()->route('admin.pengaduan.show', $pengaduan)
            ->with('sukses', 'Tanggapan dan status pengaduan berhasil disimpan.');
    }
}
