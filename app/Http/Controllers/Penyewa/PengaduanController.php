<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePengaduanRequest;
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

        $pengaduans = Pengaduan::where('user_id', $request->user()->id)
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statuses = self::STATUSES;

        return view('penyewa.pengaduan.index', compact('pengaduans', 'status', 'statuses'));
    }

    public function create()
    {
        return view('penyewa.pengaduan.create', [
            'judul' => 'Buat Pengaduan',
            'deskripsi' => 'Laporkan keluhan atau kerusakan.',
        ]);
    }

    public function store(StorePengaduanRequest $request)
    {
        $data = $request->safe()->only(['judul', 'isi']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pengaduan', 'uploads');
        }

        $data['user_id'] = $request->user()->id;
        $data['status'] = 'diajukan';

        Pengaduan::create($data);

        return redirect()->route('penyewa.pengaduan.index')
            ->with('sukses', 'Pengaduan berhasil dikirim.');
    }

    public function show(Request $request, Pengaduan $pengaduan)
    {
        if ($pengaduan->user_id !== $request->user()->id) {
            abort(404, 'Pengaduan tidak ditemukan.');
        }

        $statuses = self::STATUSES;

        return view('penyewa.pengaduan.show', compact('pengaduan', 'statuses'));
    }
}
