<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * menambahkan kolom id_pelaporan ke tabel aspirasi sebagai foreign key yang merujuk ke id_pelaporan di tabel input_aspirasi, dengan cascade on update dan delete, serta membuatnya unik
     */
    public function up(): void
    {
        if (! Schema::hasTable('aspirasi')) {
            return;
        }

        Schema::table('aspirasi', function (Blueprint $table) {
            if (! Schema::hasColumn('aspirasi', 'id_pelaporan')) {
                $table->string('id_pelaporan')->nullable()->after('id_aspirasi');
                $table->foreign('id_pelaporan')
                    ->references('id_pelaporan')
                    ->on('input_aspirasi')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();
                $table->unique('id_pelaporan');
            }
        });
    }

    /**
     * membalikkan migrasi
     */
    public function down(): void
    {
        if (! Schema::hasTable('aspirasi') || ! Schema::hasColumn('aspirasi', 'id_pelaporan')) {
            return;
        }

        Schema::table('aspirasi', function (Blueprint $table) {
            $table->dropUnique('aspirasi_id_pelaporan_unique');
            $table->dropForeign(['id_pelaporan']);
            $table->dropColumn('id_pelaporan');
        });
    }
};
