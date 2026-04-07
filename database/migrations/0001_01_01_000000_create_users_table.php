<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * membuat tabel users untuk menyimpan data pengguna dengan kolom id sebagai primary key, nis sebagai string unik yang dapat bernilai null, name sebagai string untuk menyimpan nama pengguna, kelas sebagai string yang dapat bernilai null, email sebagai string unik untuk menyimpan alamat email pengguna, email_verified_at sebagai timestamp yang dapat bernilai null untuk mencatat waktu verifikasi email, password sebagai string untuk menyimpan kata sandi pengguna, remember_token sebagai string untuk menyimpan token "remember me", dan timestamps untuk mencatat waktu pembuatan dan pembaruan data pengguna. Selain itu, juga membuat tabel password_reset_tokens untuk menyimpan token reset password dengan kolom email sebagai primary key, token sebagai string untuk menyimpan token reset password, dan created_at sebagai timestamp yang dapat bernilai null untuk mencatat waktu pembuatan token reset password. Juga membuat tabel sessions untuk menyimpan data sesi pengguna dengan kolom id sebagai primary key, user_id sebagai foreign key yang merujuk ke tabel users dan dapat bernilai null, ip_address sebagai string dengan panjang 45 karakter yang dapat bernilai null untuk menyimpan alamat IP pengguna, user_agent sebagai text yang dapat bernilai null untuk menyimpan informasi user agent pengguna, payload sebagai longText untuk menyimpan data sesi dalam bentuk payload, dan last_activity sebagai integer yang diindeks untuk mencatat waktu aktivitas terakhir sesi.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique()->nullable();
            $table->string('name');
            $table->string('kelas')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * membalikkan migrasi dengan menghapus tabel users, password_reset_tokens, dan sessions jika ada
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
