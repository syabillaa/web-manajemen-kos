<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pembayarans')) {
            Schema::create('pembayarans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tagihan_id')->constrained('tagihans')->cascadeOnDelete();
                $table->date('tgl_bayar');
                $table->unsignedBigInteger('nominal');
                $table->string('metode')->default('transfer'); // transfer, ewallet, tunai
                $table->string('bukti')->nullable(); // path file
                $table->string('status_verifikasi')->default('menunggu'); // menunggu, disetujui, ditolak
                $table->text('catatan_verifikasi')->nullable();
                $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('tgl_verifikasi')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pengumumans')) {
            Schema::create('pengumumans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('dibuat_oleh')->constrained('users');
                $table->string('judul');
                $table->text('isi');
                $table->string('kategori')->default('umum'); // umum, penting, pemeliharaan, tagihan
                $table->boolean('penting')->default(false);
                $table->timestamp('tgl_tayang')->nullable();
                $table->timestamp('tgl_berakhir')->nullable();
                $table->string('status')->default('aktif'); // aktif, arsip
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumumans');
        Schema::dropIfExists('pembayarans');
    }
};