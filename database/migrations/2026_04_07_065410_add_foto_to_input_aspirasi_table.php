<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * menambahkan kolom foto ke tabel input_aspirasi
     */
    public function up(): void
    {
        Schema::table('input_aspirasi', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('ket');
        });
    }

    /**
     * membalikkan migrasi
     */
    public function down(): void
    {
        Schema::table('input_aspirasi', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};
