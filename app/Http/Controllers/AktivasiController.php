<?php

namespace App\Http\Controllers;

use App\Actions\AktifkanAkunPenyewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AktivasiController extends Controller
{
    public function show(Request $request)
    {
        if (! $request->user()->must_change_password) {
            return redirect()->route('dashboard');
        }

        return view('auth.aktivasi');
    }

    public function simpan(Request $request, AktifkanAkunPenyewa $aktifkanAkunPenyewa)
    {
        $user = $request->user();

        if (! $user->must_change_password) {
            return redirect()->route('dashboard');
        }

        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        if (Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'Password baru tidak boleh sama dengan password sementara.',
            ]);
        }

        $aktifkanAkunPenyewa->handle($user, $data['password']);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('sukses', 'Password berhasil dibuat. Akun Anda sudah aktif.');
    }
}
