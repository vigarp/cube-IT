<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\EventTrackFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventTrack extends Model
{
    /** @use HasFactory<EventTrackFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'short_name',
        'slug',
        'slogan',
        'accent_color',
        'show_as_pillar',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'show_as_pillar' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Daftar nama track terurut dari database (fallback ke konstanta standar jika kosong).
     *
     * @return list<string>
     */
    public static function trackNames(): array
    {
        $names = self::orderBy('sort_order')
            ->orderBy('id')
            ->pluck('name')
            ->all();

        return $names !== [] ? $names : Merchandise::EVENT_TRACKS;
    }

    /**
     * Peta slug => nama track dari database.
     *
     * @return array<string, string>
     */
    public static function slugMap(): array
    {
        $map = self::orderBy('sort_order')
            ->orderBy('id')
            ->pluck('name', 'slug')
            ->all();

        return $map !== [] ? $map : Merchandise::TRACK_SLUGS;
    }

    /**
     * Peta nama track => warna aksen hex.
     *
     * @return array<string, string>
     */
    public static function accentMap(): array
    {
        $map = self::pluck('accent_color', 'name')->all();

        return $map !== [] ? $map : Merchandise::TRACK_ACCENTS;
    }
}
