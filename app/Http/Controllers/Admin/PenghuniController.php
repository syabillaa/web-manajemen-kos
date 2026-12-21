<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PenghuniController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $statuses = ['menunggu_aktivasi', 'aktif', 'selesai'];

        if (! in_array($status, $statuses, true)) {
            $status = '';
        }

        $passwordSementara = $request->session()->pull('password_sementara');

        $penghunis = Penghuni::with(['user', 'kamar'])
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($query) use ($cari) {
                    $query->where('nama', 'like', "%{$cari}%")
                        ->orWhere('no_identitas', 'like', "%{$cari}%")
                        ->orWhereHas('user', function ($query) use ($cari) {
                            $query->where('name', 'like', "%{$cari}%")
                                ->orWhere('email', 'like', "%{$cari}%")
                                ->orWhere('no_hp', 'like', "%{$cari}%");
                        })
                        ->orWhereHas('kamar', function ($query) use ($cari) {
                            $query->where('nomor', 'like', "%{$cari}%");
                        });
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.penghuni.index', compact('penghunis', 'cari', 'status', 'statuses', 'passwordSementara'));
    }

    public function create()
    {
        $kamars = Kamar::where('status', 'tersedia')->orderBy('nomor')->get();

        return view('admin.penghuni.create', compact('kamars'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403, 'Anda tidak memiliki akses ke halaman ini.');

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20', 'unique:users,no_hp'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_identitas' => ['required', 'string', 'max:50', 'unique:penghunis,no_identitas'],
            'alamat_asal' => ['required', 'string', 'max:1000'],
            'kontak_darurat' => ['required', 'string', 'max:100'],
            'kamar_id' => ['required', Rule::exists('kamars', 'id')->where('status', 'tersedia')],
            'tgl_mulai' => ['required', 'date'],
            'harga_sewa' => ['required', 'integer', 'min:1'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.unique' => 'Nomor HP sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_identitas.required' => 'Nomor identitas wajib diisi.',
            'no_identitas.unique' => 'Nomor identitas sudah terdaftar.',
            'alamat_asal.required' => 'Alamat asal wajib diisi.',
            'kontak_darurat.required' => 'Kontak darurat wajib diisi.',
            'kamar_id.required' => 'Kamar wajib dipilih.',
            'kamar_id.exists' => 'Kamar yang dipilih tidak tersedia.',
            'tgl_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tgl_mulai.date' => 'Tanggal mulai tidak valid.',
            'harga_sewa.required' => 'Harga sewa wajib diisi.',
            'harga_sewa.integer' => 'Harga sewa harus berupa angka.',
            'harga_sewa.min' => 'Harga sewa minimal 1.',
        ]);

        $passwordSementara = Str::random(12);

        DB::transaction(function () use ($data, $passwordSementara) {
            $kamar = Kamar::where('id', $data['kamar_id'])
                ->where('status', 'tersedia')
                ->lockForUpdate()
                ->first();

            if (! $kamar) {
                throw ValidationException::withMessages([
                    'kamar_id' => 'Kamar yang dipilih tidak tersedia.',
                ]);
            }

            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'no_hp' => $data['no_hp'],
                'password' => $passwordSementara,
                'role' => 'penyewa',
                'status_akun' => 'aktif',
                'must_change_password' => true,
            ]);

            Penghuni::create([
                'user_id' => $user->id,
                'kamar_id' => $kamar->id,
                'nama' => $data['nama'],
                'no_identitas' => $data['no_identitas'],
                'alamat_asal' => $data['alamat_asal'],
                'kontak_darurat' => $data['kontak_darurat'],
                'tgl_mulai' => $data['tgl_mulai'],
                'harga_sewa' => $data['harga_sewa'],
                'status' => 'menunggu_aktivasi',
            ]);

            $kamar->update(['status' => 'dipesan']);
        });

        return redirect()->route('admin.penghuni.index')->with([
            'sukses' => 'Penyewa berhasil didaftarkan.',
            'password_sementara' => $passwordSementara,
        ]);
    }

    public function show(Penghuni $penghuni)
    {
        $penghuni->load(['user', 'kamar']);
        $tagihans = DB::table('tagihans')
            ->where('penghuni_id', $penghuni->id)
            ->orderByDesc('id')
            ->get();

        return view('admin.penghuni.show', compact('penghuni', 'tagihans'));
    }

    public function resetPassword(Request $request, Penghuni $penghuni)
    {
        abort_unless($request->user()->role === 'admin', 403, 'Anda tidak memiliki akses ke halaman ini.');

        if ($penghuni->status !== 'menunggu_aktivasi') {
            return back()->with('error', 'Password sementara hanya dapat direset untuk penghuni yang menunggu aktivasi.');
        }

        $passwordSementara = Str::random(12);

        DB::transaction(function () use ($penghuni, $passwordSementara) {
            $user = User::findOrFail($penghuni->user_id);
            $user->update([
                'password' => $passwordSementara,
                'must_change_password' => true,
                'status_akun' => 'aktif',
            ]);
        });

        return redirect()->route('admin.penghuni.index')->with([
            'sukses' => 'Password sementara berhasil dibuat ulang.',
            'password_sementara' => $passwordSementara,
        ]);
    }

    public function akhiriSewa(Request $request, Penghuni $penghuni)
    {
        abort_unless($request->user()->role === 'admin', 403, 'Anda tidak memiliki akses ke halaman ini.');

        if ($penghuni->status !== 'aktif') {
            return back()->with('error', 'Sewa hanya dapat diakhiri untuk penghuni aktif.');
        }

        $data = $request->validate([
            'tgl_selesai' => ['required', 'date', 'after_or_equal:'.$penghuni->tgl_mulai->toDateString()],
        ], [
            'tgl_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tgl_selesai.date' => 'Tanggal selesai tidak valid.',
            'tgl_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        $tagihanTertunda = DB::table('tagihans')
            ->where('penghuni_id', $penghuni->id)
            ->where('status', '!=', 'lunas')
            ->exists();

        if ($tagihanTertunda) {
            return back()->withInput()->with('error', 'Selesaikan semua tagihan terlebih dahulu sebelum mengakhiri sewa.');
        }

        DB::transaction(function () use ($penghuni, $data) {
            $penghuni->update([
                'status' => 'selesai',
                'tgl_selesai' => $data['tgl_selesai'],
            ]);
            $penghuni->kamar()->update(['status' => 'tersedia']);
            $penghuni->user()->update(['status_akun' => 'nonaktif']);

            DB::table('sessions')->where('user_id', $penghuni->user_id)->delete();
        });

        return redirect()->route('admin.penghuni.index')->with('sukses', 'Sewa berhasil diakhiri. Kamar kembali tersedia dan akun penyewa dinonaktifkan.');
    }
}
