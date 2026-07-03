<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produk>
 */
class ProdukFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $hargaBeli = fake()->numberBetween(5, 200) * 5000;
        $hargaJual = $hargaBeli + (fake()->numberBetween(2, 20) * 5000);

        return [
            'kode_produk' => 'PRD-'.fake()->unique()->numberBetween(10000, 99999),
            'nama' => ucfirst(fake()->words(3, true)),
            'kategori_id' => Kategori::factory(),
            'merk' => fake()->randomElement(['Samsung', 'Nike', 'Unilever', 'Asus', 'Toyota', 'Honda', 'Lego', 'Logitech']),
            'harga_beli' => $hargaBeli,
            'harga_jual' => $hargaJual,
            'diskon' => fake()->randomElement([0, 0, 0, 5, 10, 15, 20]),
            'stok' => fake()->numberBetween(0, 150),
        ];
    }
}
