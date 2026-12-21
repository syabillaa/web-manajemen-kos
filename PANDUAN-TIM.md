# Panduan Tim - Arunika Kost

## Kontrak route (jangan ubah nama)
- `/` -> `home`
- `/masuk` (GET/POST) -> `login`, `login.proses`
- `/daftar` (GET/POST) -> `register`, `register.proses`
- `/keluar` (POST) -> `logout`
- `/dashboard` (GET, auth) -> `dashboard`
- `/aktivasi` (GET/POST, auth) -> `aktivasi`, `aktivasi.simpan`

Route stub per modul ditaruh di `routes/modul/*.php` (autoload dari `routes/web.php` di dalam middleware `auth` + `password.diganti`).

## Kontrak role & akses
- Role: `pemilik`, `admin`, `penyewa`, `calon_penyewa`.
- Akses role di route: `middleware('role:admin,pemilik')` (alias dari `bootstrap/app.php`).
- Akun `must_change_password = true` wajib ganti password lewat `/aktivasi` (middleware `password.diganti`).

## Akun contoh (hasil seeder)
- `pemilik@kos.test` / `password` (pemilik)
- `admin@kos.test` / `password` (admin)
- `rina@kos.test` / `password` (penyewa aktif, kamar 101)
- `sari@kos.test` / `password` (penyewa aktif, kamar 102)
- `baru@kos.test` / `password` (penyewa, `must_change_password=true`, kamar 104 menunggu aktivasi)

## Sumber menu/pintasan
- Satu sumber: `config/menu.php` (`menu` per peran + `pintasan` per peran).
- Helper: `app/Support/MenuNavigasi.php` (cek `Route::has`, URL, status aktif).
- Navbar (`resources/views/layouts/app.blade.php`) dan kartu "Pintasan" dashboard memakai sumber yang sama.

## Struktur route modul (stub)
- `routes/modul/info-kos.php`: `admin.info-kos.edit` (pemilik,admin) -> `Admin\KosController@edit`
- `routes/modul/kamar.php`: `admin.kamar.index/create` (pemilik,admin) -> `Admin\KamarController`
- `routes/modul/pengajuan.php`: `pemilik.pengajuan.index` (pemilik), `admin.pengajuan.index` (admin), `calon.pengajuan.index/create` (calon_penyewa)
- `routes/modul/penghuni.php`: `admin.penghuni.index/create` (pemilik,admin) -> `Admin\PenghuniController`
- `routes/modul/tagihan.php`: `admin.tagihan.index/create` (pemilik,admin), `penyewa.tagihan.index` (penyewa)
- `routes/modul/pengaduan.php`: `admin.pengaduan.index` (pemilik,admin), `penyewa.pengaduan.index/create` (penyewa)
- `routes/modul/pengumuman.php`: `admin.pengumuman.index/create` (pemilik,admin), `pengumuman.index` (semua peran login)
- `routes/modul/profil.php`: `profil.edit` (semua peran login) -> `ProfilController@edit`

## Controller stub (TODO modul)
- B (kamar/kos/pengajuan): `Admin/KosController`, `Admin/KamarController`, `Admin/PengajuanSewaController`, `Pemilik/PengajuanSewaController`, `Calon/PengajuanController`
- C (penghuni/tagihan): `Admin/PenghuniController`, `Admin/TagihanController`, `Penyewa/TagihanController`
- D (pengaduan/pengumuman/profil): `Admin/PengaduanController`, `Penyewa/PengaduanController`, `Admin/PengumumanController`, `PengumumanController`, `ProfilController`

## View stub
- Komponen kerangka: `resources/views/components/halaman-header.blade.php`, `resources/views/components/kosong.blade.php`.
- Halaman stub: `resources/views/admin/*`, `resources/views/pemilik/*`, `resources/views/calon/*`, `resources/views/penyewa/*`, `resources/views/umum/*` (sesuai route di atas).

## Aturan kolaborasi
- Jangan ubah migration yang sudah ada / nama route existing / logika controller existing tanpa koordinasi.
- Jangan ubah validasi/middleware existing; tambah fitur lewat file baru.
- Simpan CSS custom di `public/css/app.css` (tanpa npm/Vite).
- Pakai komponen Bootstrap dulu; hindari duplikasi markup.
- Jangan commit/push kecuali diminta.

## Definition of Done fitur
- Route baru tidak bentrok nama existing.
- Ada validasi server-side (FormRequest disarankan) untuk input form.
- Ada pesan sukses/gagal yang jelas (Bahasa Indonesia).
- View mobile + desktop rapi (Bootstrap).
- Role akses halaman sesuai (`admin/pemilik/penyewa/calon_penyewa`).
- Ditambah test feature minimal untuk alur utama.

## Contoh pola route modul
```php
use App\Http\Controllers\Admin\KamarController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:pemilik,admin')->group(function () {
    Route::get('/admin/kamar', [KamarController::class, 'index'])->name('admin.kamar.index');
});
```
