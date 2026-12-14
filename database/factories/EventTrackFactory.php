<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\EventTrack;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<EventTrack>
 */
class EventTrackFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $shortName = ucwords(fake()->unique()->words(2, true));

        return [
            'name' => 'CUBE-IT 2026: '.$shortName,
            'short_name' => $shortName,
            'slug' => Str::slug($shortName),
            'slogan' => fake()->sentence(8),
            'accent_color' => fake()->randomElement(['#4285F4', '#ECB200', '#EA4335', '#34A853']),
            'show_as_pillar' => true,
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
