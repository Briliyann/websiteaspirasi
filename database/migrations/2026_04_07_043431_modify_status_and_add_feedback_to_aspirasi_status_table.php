<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * modifikasi kolom status di tabel aspirasi menjadi ENUM dengan nilai menunggu, proses, selesai, dan default menunggu
     */
    public function up(): void
    {
        Schema::table('aspirasi', function (Blueprint $table) {
            $table->string('status')->default('menunggu')->change();
        });
        
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE aspirasi MODIFY COLUMN status ENUM('menunggu', 'proses', 'selesai') DEFAULT 'menunggu'");
    }

    /**
     * membalikkan migrasi
     */
    public function down(): void
    {
        Schema::table('aspirasi', function (Blueprint $table) {
            $table->string('status')->default('menunggu')->change();
        });
    }
};
