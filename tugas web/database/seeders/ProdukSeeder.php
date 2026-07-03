<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = Kategori::all();

        if ($kategoris->isEmpty()) {
            Kategori::factory()->count(5)->create();
            $kategoris = Kategori::all();
        }

        for ($i = 0; $i < 20; $i++) {
            Produk::factory()->create([
                'kategori_id' => $kategoris->random()->id,
            ]);
        }
    }
}
