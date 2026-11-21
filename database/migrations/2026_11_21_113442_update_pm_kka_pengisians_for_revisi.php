<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pm_kka_pengisians', function (Blueprint $table) {
            $table->string('siklus', 50)->nullable()->after('kelas_fase');
            $table->json('level_3_jawaban')->nullable()->after('level_2_jawaban');
            $table->json('level_4_jawaban')->nullable()->after('level_3_jawaban');
            $table->json('pertanyaan_terbuka')->nullable()->after('catatan_lainnya');
        });
    }

    public function down(): void
    {
        Schema::table('pm_kka_pengisians', function (Blueprint $table) {
            $table->dropColumn([
                'siklus',
                'level_3_jawaban',
                'level_4_jawaban',
                'pertanyaan_terbuka',
            ]);
        });
    }
};