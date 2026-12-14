<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Merchandise;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Merchandise>
 */
class MerchandiseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_barang' => 'MRC-'.fake()->unique()->numberBetween(100, 999),
            'gambar' => '/images/merch/mrc-001.svg',
            'nama_barang' => fake()->words(4, true),
            'kategori' => fake()->randomElement(Merchandise::CATEGORIES),
            'event_terkait' => fake()->randomElement(Merchandise::EVENT_TRACKS),
            'harga' => fake()->numberBetween(25, 350) * 1000,
            'stok' => fake()->numberBetween(0, 100),
            'deskripsi' => fake()->sentence(14),
        ];
    }
}
