<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * menghapus kolom id_aspirasi, status, dan feedback dari tabel input_aspirasi karena tidak lagi digunakan dalam proses penyimpanan data aspirasi yang diajukan oleh siswa. Kolom-kolom tersebut sebelumnya digunakan untuk menyimpan informasi terkait status dan feedback dari aspirasi, namun sekarang sudah dipindahkan ke tabel aspirasi untuk memisahkan antara data input dan data hasil proses aspirasi.
     */
    public function up(): void
    {
        if (! Schema::hasTable('input_aspirasi')) {
            return;
        }

        Schema::table('input_aspirasi', function (Blueprint $table) {
            if (Schema::hasColumn('input_aspirasi', 'id_aspirasi')) {
                $table->dropColumn('id_aspirasi');
            }

            if (Schema::hasColumn('input_aspirasi', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('input_aspirasi', 'feedback')) {
                $table->dropColumn('feedback');
            }
        });
    }

    /**
     * membalikkan migrasi
     */
    public function down(): void
    {
        if (! Schema::hasTable('input_aspirasi')) {
            return;
        }

        Schema::table('input_aspirasi', function (Blueprint $table) {
            if (! Schema::hasColumn('input_aspirasi', 'id_aspirasi')) {
                $table->string('id_aspirasi')->nullable();
            }

            if (! Schema::hasColumn('input_aspirasi', 'status')) {
                $table->string('status')->nullable();
            }

            if (! Schema::hasColumn('input_aspirasi', 'feedback')) {
                $table->text('feedback')->nullable();
            }
        });
    }
};
