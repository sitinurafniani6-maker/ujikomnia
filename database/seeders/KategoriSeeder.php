<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategori')->insert([
            [
                'judul' => 'Berita',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Galeri',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
