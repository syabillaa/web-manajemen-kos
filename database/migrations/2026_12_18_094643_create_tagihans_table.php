<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained()->cascadeOnDelete();
            $table->string('nomor')->unique();
            $table->string('periode', 7);
            $table->string('jenis');
            $table->unsignedBigInteger('total');
            $table->date('jatuh_tempo');
            $table->string('status')->default('belum_dibayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};
