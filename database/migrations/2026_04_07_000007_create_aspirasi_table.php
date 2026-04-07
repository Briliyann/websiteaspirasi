<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * membuat tabel aspirasi dengan kolom id_aspirasi sebagai primary key, status sebagai string dengan default menunggu, id_kategori sebagai foreign key yang terhubung ke tabel kategori_aspirasis, feedback sebagai text yang nullable, dan timestamps untuk mencatat waktu pembuatan dan pembaruan data
     */
    public function up(): void
    {
        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id('id_aspirasi');
            $table->string('status')->default('menunggu');
            $table->foreignId('id_kategori')->constrained('kategori_aspirasis')->cascadeOnUpdate()->cascadeOnDelete();
            $table->text('feedback')->nullable();
            $table->timestamps();
        });
    }

    /**
     * membalikkan migrasi
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasi');
    }
};
