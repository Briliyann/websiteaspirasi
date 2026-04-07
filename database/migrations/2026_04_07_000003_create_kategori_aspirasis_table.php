<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * membuat tabel kategori_aspirasis dengan kolom id sebagai primary key, nama_kategori sebagai string untuk menyimpan nama kategori aspirasi, dan timestamps untuk mencatat waktu pembuatan dan pembaruan data kategori aspirasi
     */
    public function up(): void
    {
        Schema::create('kategori_aspirasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            $table->timestamps();
        });
    }

    /**
     * membalikkan migrasi dengan menghapus tabel kategori_aspirasis jika ada
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_aspirasis');
    }
};