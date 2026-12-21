<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class AktifkanAkunPenyewa
{
    public function handle(User $user, string $password): void
    {
        DB::transaction(function () use ($user, $password): void {
            $user->update([
                'password' => $password,
                'must_change_password' => false,
                'status_akun' => 'aktif',
            ]);

            $penghuni = DB::table('penghunis')
                ->where('user_id', $user->id)
                ->where('status', 'menunggu_aktivasi')
                ->first();

            if (! $penghuni) {
                return;
            }

            DB::table('penghunis')
                ->where('id', $penghuni->id)
                ->update([
                    'status' => 'aktif',
                    'updated_at' => now(),
                ]);

            DB::table('kamars')
                ->where('id', $penghuni->kamar_id)
                ->update([
                    'status' => 'terisi',
                    'updated_at' => now(),
                ]);

            DB::table('tagihans')->insert([
                'penghuni_id' => $penghuni->id,
                'nomor' => 'INV-'.now()->format('ymd').'-'.$penghuni->id,
                'periode' => now()->format('Y-m'),
                'jenis' => 'sewa',
                'total' => $penghuni->harga_sewa,
                'jatuh_tempo' => now()->addDays(7)->toDateString(),
                'status' => 'belum_dibayar',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }
}
