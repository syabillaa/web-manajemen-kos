<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    private const BATAS_GAGAL = 5;

    private const LAMA_KUNCI = 900;

    private function kunciLaju(Request $request, string $identitas): string
    {
        return 'login:'.sha1(mb_strtolower($identitas).'|'.$request->ip());
    }

    private function pesanTerkunci(int $detik): string
    {
        $menit = intdiv($detik, 60);
        $sisaDetik = $detik % 60;

        return "Terlalu banyak percobaan login. Coba lagi dalam {$menit} menit {$sisaDetik} detik.";
    }

    private function cariUser(string $identitas): ?User
    {
        $kolom = filter_var($identitas, FILTER_VALIDATE_EMAIL) ? 'email' : 'no_hp';

        return User::where($kolom, $identitas)->first();
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $identitas = trim((string) ($request->input('email') ?? $request->input('identitas') ?? $request->input('login')));
        $request->merge(['email' => $identitas]);

        $data = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email atau nomor HP wajib diisi.',
            'email.string' => 'Email atau nomor HP tidak valid.',
            'email.max' => 'Email atau nomor HP terlalu panjang.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $kunci = $this->kunciLaju($request, $identitas);

        if (RateLimiter::tooManyAttempts($kunci, self::BATAS_GAGAL)) {
            return back()
                ->withErrors(['email' => $this->pesanTerkunci(RateLimiter::availableIn($kunci))])
                ->onlyInput('email');
        }

        $user = $this->cariUser($identitas);

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($kunci, self::LAMA_KUNCI);

            return back()
                ->withErrors(['email' => 'Email, nomor HP, atau password salah.'])
                ->onlyInput('email');
        }

        if ($user->status_akun !== 'aktif') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Akun Anda tidak aktif. Hubungi admin.'])
                ->onlyInput('email');
        }

        Auth::login($user, $request->boolean('ingat'));
        $request->session()->regenerate();
        RateLimiter::clear($kunci);

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20', 'unique:users,no_hp'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'no_hp.unique' => 'Nomor HP sudah terdaftar.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'password' => $data['password'],
            'role' => 'calon_penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
