<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Merchandise;
use Illuminate\Database\Seeder;
use RuntimeException;

class MerchandiseSeeder extends Seeder
{
    /**
     * Seed 7 official merchandise items for CUBE-IT 2026.
     */
    public function run(): void
    {
        $jsonPath = database_path('data/merchandises.json');
        $rawContent = file_get_contents($jsonPath);

        if ($rawContent === false) {
            throw new RuntimeException('Unable to read merchandise seed dataset.');
        }

        /** @var list<array<string, mixed>> $items */
        $items = json_decode($rawContent, true, 512, JSON_THROW_ON_ERROR);

        foreach ($items as $item) {
            Merchandise::updateOrCreate(
                ['id_barang' => $item['id_barang']],
                $item,
            );
        }
    }
}
