<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

class MenuNavigasi
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function grup(string $peran): array
    {
        $items = config('menu.menu.'.$peran, []);

        return array_map(fn (array $item): array => self::prosesItem($item), $items);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function pintasan(string $peran): array
    {
        $items = config('menu.pintasan.'.$peran, []);

        return array_map(fn (array $item): array => self::prosesItem($item), $items);
    }

    public static function labelPeran(string $peran): string
    {
        return match ($peran) {
            'calon_penyewa' => 'Calon Penyewa',
            default => ucfirst($peran),
        };
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private static function prosesItem(array $item): array
    {
        $label = (string) ($item['label'] ?? '');
        $ikon = (string) ($item['ikon'] ?? 'bi-circle');
        $deskripsi = (string) ($item['deskripsi'] ?? '');

        if (isset($item['grup']) && is_array($item['grup'])) {
            $children = array_values(array_map(fn (array $child): array => self::prosesItem($child), $item['grup']));
            $aktif = collect($children)->contains(fn (array $child): bool => (bool) data_get($child, 'aktif', false));

            return [
                'tipe' => 'grup',
                'label' => $label,
                'ikon' => $ikon,
                'url' => null,
                'aktif' => $aktif,
                'tersedia' => true,
                'items' => $children,
                'deskripsi' => $deskripsi,
            ];
        }

        $namaRoute = $item['route'] ?? null;
        $ada = is_string($namaRoute) && Route::has($namaRoute);
        $params = is_array($item['params'] ?? null) ? $item['params'] : [];
        $hash = isset($item['hash']) && $item['hash'] !== '' ? '#'.$item['hash'] : '';
        $polaAktif = $item['aktif'] ?? $namaRoute;

        return [
            'tipe' => 'item',
            'label' => $label,
            'ikon' => $ikon,
            'url' => $ada ? route($namaRoute, $params).$hash : route('dashboard'),
            'aktif' => $ada && is_string($polaAktif) ? request()->routeIs($polaAktif) : false,
            'tersedia' => $ada,
            'items' => [],
            'deskripsi' => $deskripsi,
        ];
    }
}
