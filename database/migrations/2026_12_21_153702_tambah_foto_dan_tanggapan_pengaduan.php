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
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('isi');
            $table->text('tanggapan')->nullable()->after('status');
            $table->foreignId('ditanggapi_oleh')->nullable()->after('tanggapan')->constrained('users')->nullOnDelete();
            $table->timestamp('tgl_tanggapan')->nullable()->after('ditanggapi_oleh');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->dropForeign(['ditanggapi_oleh']);
            $table->dropIndex(['status']);
            $table->dropColumn(['foto', 'tanggapan', 'ditanggapi_oleh', 'tgl_tanggapan']);
        });
    }
};
