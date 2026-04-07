<?php

namespace Database\Seeders;

use App\Models\KategoriAspirasi;
use Illuminate\Database\Seeder;

class KategoriAspirasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            'Akademik',
            'Sarana dan Prasarana',
            'Kebersihan',
            'Keamanan',
            'Layanan Sekolah',
            'Lainnya',
        ];

        foreach ($kategori as $namaKategori) {
            KategoriAspirasi::query()->firstOrCreate([
                'nama_kategori' => $namaKategori,
            ]);
        }
    }
}