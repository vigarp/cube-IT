<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\EventTrack;
use Illuminate\Database\Seeder;
use RuntimeException;

class EventTrackSeeder extends Seeder
{
    /**
     * Seed official CUBE-IT 2026 event tracks.
     */
    public function run(): void
    {
        $jsonPath = database_path('data/event_tracks.json');
        $rawContent = file_get_contents($jsonPath);

        if ($rawContent === false) {
            throw new RuntimeException('Unable to read event tracks seed dataset.');
        }

        /** @var list<array<string, mixed>> $tracks */
        $tracks = json_decode($rawContent, true, 512, JSON_THROW_ON_ERROR);

        foreach ($tracks as $track) {
            EventTrack::updateOrCreate(
                ['slug' => $track['slug']],
                $track,
            );
        }
    }
}
