<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * membuat tabel aspirasis dengan kolom id_pelaporan sebagai primary key, nis sebagai foreign key yang merujuk ke tabel users, id_kategori sebagai foreign key yang merujuk ke tabel kategori_aspirasis, lokasi sebagai string, ket sebagai text, dan timestamps untuk mencatat waktu pembuatan dan pembaruan data aspirasi
     */
    public function up(): void
    {
        Schema::create('aspirasis', function (Blueprint $table) {
            $table->string('id_pelaporan')->primary();
            $table->string('nis');
            $table->foreignId('id_kategori')->constrained('kategori_aspirasis')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('lokasi');
            $table->text('ket');
            $table->timestamps();

            $table->foreign('nis')->references('nis')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    /**
     * membalikkan migrasi
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasis');
    }
};