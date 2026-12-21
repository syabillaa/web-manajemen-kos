<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\MenuNavigasi;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class NavigationRoleTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_navbar_tamu_menampilkan_menu_landing(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Beranda')
            ->assertSee('Kamar')
            ->assertSee('Masuk')
            ->assertSee('Daftar')
            ->assertDontSee('Keluar');
    }

    public function test_navbar_admin_menampilkan_menu_dan_dropdown_akun(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'status_akun' => 'aktif',
            'must_change_password' => false,
        ]);

        $respons = $this->actingAs($user)->get(route('dashboard'));

        $respons->assertOk()
            ->assertSee('Properti')
            ->assertSee('Layanan')
            ->assertSee('Keluar')
            ->assertSee('Profil')
            ->assertSee('Kelola Kamar')
            ->assertSee('Pengumuman')
            ->assertDontSee('Pengajuan Saya')
            ->assertDontSee('Tagihan Saya');
    }

    public function test_navbar_penyewa_dan_calon_penyewa_sesuai_peran(): void
    {
        $penyewa = User::factory()->create([
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => false,
        ]);
        $calon = User::factory()->create([
            'role' => 'calon_penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => false,
        ]);

        $this->actingAs($penyewa)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tagihan Saya')
            ->assertSee('Pengaduan Saya')
            ->assertDontSee('Properti');

        $this->actingAs($calon)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pengajuan Saya')
            ->assertSee('Lihat Kamar')
            ->assertDontSee('Tagihan Saya');
    }

    public function test_dashboard_keempat_peran_menghasilkan_200_dan_menu_peran_masing_masing(): void
    {
        $kasus = [
            'admin' => ['Properti', 'Penghuni', 'Tagihan'],
            'pemilik' => ['Persetujuan Sewa', 'Pantau', 'Pengumuman'],
            'penyewa' => ['Tagihan Saya', 'Pengaduan Saya', 'Pengumuman'],
            'calon_penyewa' => ['Lihat Kamar', 'Pengajuan Saya', 'Pengumuman'],
        ];

        foreach ($kasus as $peran => $labelYangHarusAda) {
            $user = User::factory()->create([
                'role' => $peran,
                'status_akun' => 'aktif',
                'must_change_password' => false,
            ]);

            $respons = $this->actingAs($user)->get(route('dashboard'));
            $respons->assertOk();

            foreach ($labelYangHarusAda as $label) {
                $respons->assertSee($label);
            }
        }
    }

    public function test_menu_bergrup_menampilkan_anak_dan_menu_biasa_tanpa_items_tetap_aman(): void
    {
        Config::set('menu.menu.admin', [
            [
                'label' => 'Grup Uji',
                'ikon' => 'bi-folder',
                'grup' => [
                    ['label' => 'Anak Satu', 'route' => 'dashboard', 'ikon' => 'bi-dot', 'aktif' => 'dashboard'],
                ],
            ],
            ['label' => 'Menu Biasa', 'route' => 'dashboard', 'ikon' => 'bi-house-door', 'aktif' => 'dashboard'],
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'status_akun' => 'aktif',
            'must_change_password' => false,
        ]);

        $menu = MenuNavigasi::grup('admin');
        $this->assertSame('grup', $menu[0]['tipe']);
        $this->assertCount(1, $menu[0]['items']);
        $this->assertSame('Anak Satu', $menu[0]['items'][0]['label']);
        $this->assertSame('item', $menu[1]['tipe']);
        $this->assertSame([], $menu[1]['items']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Grup Uji')
            ->assertSee('Anak Satu')
            ->assertSee('Menu Biasa');
    }

    public function test_user_must_change_password_melihat_navbar_minimal_dan_tidak_error(): void
    {
        $user = User::factory()->create([
            'role' => 'penyewa',
            'status_akun' => 'aktif',
            'must_change_password' => true,
        ]);

        $respons = $this->actingAs($user)->get(route('aktivasi'));

        $respons->assertOk()
            ->assertSee('Keluar')
            ->assertDontSee('Tagihan Saya')
            ->assertDontSee('Pengaduan Saya')
            ->assertDontSee('Lihat Kamar')
            ->assertDontSee('Properti');

        // Navbar minimal: tidak ada menu peran; footer global tetap boleh menampilkan tautan Beranda.
        $this->assertStringNotContainsString('href="'.route('dashboard').'" class="nav-link', $respons->getContent());
    }

    public function test_semua_halaman_menu_keempat_peran_aman_dari_placeholder_todo(): void
    {
        $menuPerPeran = [
            'admin' => [
                'dashboard',
                'admin.kamar.index',
                'admin.info-kos.edit',
                'admin.pengajuan.index',
                'admin.penghuni.index',
                'admin.tagihan.index',
                'admin.pengaduan.index',
                'admin.pengumuman.index',
                'profil.edit',
            ],
            'pemilik' => [
                'dashboard',
                'pemilik.pengajuan.index',
                'admin.kamar.index',
                'admin.info-kos.edit',
                'admin.penghuni.index',
                'admin.tagihan.index',
                'admin.pengaduan.index',
                'admin.pengumuman.index',
                'profil.edit',
            ],
            'penyewa' => [
                'dashboard',
                'penyewa.tagihan.index',
                'penyewa.pengaduan.index',
                'pengumuman.index',
                'profil.edit',
            ],
            'calon_penyewa' => [
                'dashboard',
                'calon.pengajuan.index',
                'pengumuman.index',
                'profil.edit',
            ],
        ];

        foreach ($menuPerPeran as $peran => $routes) {
            $user = User::factory()->create([
                'role' => $peran,
                'status_akun' => 'aktif',
                'must_change_password' => false,
            ]);

            foreach ($routes as $name) {
                $respons = $this->actingAs($user)->get(route($name));
                $respons->assertOk();
                $respons->assertDontSee('TODO modul');
            }
        }
    }
}
