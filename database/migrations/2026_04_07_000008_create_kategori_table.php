<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * membuat tabel kategori dengan kolom id_kategori sebagai primary key dan ket_kategori sebagai string untuk menyimpan nama kategori aspirasi
     */
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('ket_kategori');
        });
    }

    /**
     * membalikkan migrasi
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};
