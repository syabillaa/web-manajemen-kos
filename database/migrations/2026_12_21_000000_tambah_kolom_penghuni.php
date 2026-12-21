<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penghunis', function (Blueprint $table) {
            $table->string('no_identitas', 50)->nullable()->unique()->after('nama');
            $table->text('alamat_asal')->nullable()->after('no_identitas');
            $table->string('kontak_darurat', 100)->nullable()->after('alamat_asal');
            $table->date('tgl_selesai')->nullable()->after('tgl_mulai');
        });
    }

    public function down(): void
    {
        Schema::table('penghunis', function (Blueprint $table) {
            $table->dropColumn(['no_identitas', 'alamat_asal', 'kontak_darurat', 'tgl_selesai']);
        });
    }
};
