<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Elektronik'],
            ['nama_kategori' => 'Pakaian'],
            ['nama_kategori' => 'Makanan & Minuman'],
            ['nama_kategori' => 'Kecantikan'],
            ['nama_kategori' => 'Buku'],
        ];

        foreach ($categories as $category) {
            Kategori::firstOrCreate($category);
        }
    }
}
