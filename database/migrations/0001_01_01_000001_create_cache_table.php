<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * membuat tabel cache untuk menyimpan data cache dengan kolom key sebagai primary key, value sebagai mediumText untuk menyimpan nilai cache, dan expiration sebagai bigInteger untuk menyimpan waktu kedaluwarsa cache, serta tabel cache_locks untuk menyimpan data kunci cache dengan kolom key sebagai primary key, owner sebagai string untuk menyimpan pemilik kunci, dan expiration sebagai bigInteger untuk menyimpan waktu kedaluwarsa kunci
     */
    public function up(): void
    {
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->bigInteger('expiration')->index();
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->bigInteger('expiration')->index();
        });
    }

    /**
     * membalikkan migrasi dengan menghapus tabel cache dan cache_locks jika ada
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
