<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * mengubah nama tabel aspirasis menjadi input_aspirasi jika tabel aspirasis ada dan tabel input_aspirasi belum ada
     */
    public function up(): void
    {
        if (Schema::hasTable('aspirasis') && ! Schema::hasTable('input_aspirasi')) {
            Schema::rename('aspirasis', 'input_aspirasi');
        }
    }

    /**
     * membalikkan migrasi
     */
    public function down(): void
    {
        if (Schema::hasTable('input_aspirasi') && ! Schema::hasTable('aspirasis')) {
            Schema::rename('input_aspirasi', 'aspirasis');
        }
    }
};
