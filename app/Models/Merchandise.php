<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MerchandiseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchandise extends Model
{
    /** @use HasFactory<MerchandiseFactory> */
    use HasFactory;

    public const LOW_STOCK_THRESHOLD = 5;

    public const STATUS_AVAILABLE = 'Tersedia';

    public const STATUS_LOW_STOCK = 'Stok Menipis';

    public const STATUS_SOLD_OUT = 'Sold Out';

    /**
     * Daftar zona pameran (Event Tracks) resmi CUBE-IT 2026.
     *
     * @var list<string>
     */
    public const EVENT_TRACKS = [
        'CUBE-IT 2026: Main Event',
        'CUBE-IT 2026: Computing',
        'CUBE-IT 2026: Utility & Energy',
        'CUBE-IT 2026: Beyond Connectivity',
        'CUBE-IT 2026: Earth Orbit',
    ];

    /**
     * Daftar kategori merchandise standar.
     *
     * @var list<string>
     */
    public const CATEGORIES = [
        'Baju',
        'Topi',
        'Jaket',
        'Tumbler',
        'Keychain',
        'Tas Totebag',
        'Aksesoris',
        'Lainnya',
    ];

    /**
     * Peta slug singkat ke nama lengkap Event Track untuk query URL yang ringkas.
     *
     * @var array<string, string>
     */
    public const TRACK_SLUGS = [
        'main-event' => 'CUBE-IT 2026: Main Event',
        'computing' => 'CUBE-IT 2026: Computing',
        'utility-energy' => 'CUBE-IT 2026: Utility & Energy',
        'beyond-connectivity' => 'CUBE-IT 2026: Beyond Connectivity',
        'earth-orbit' => 'CUBE-IT 2026: Earth Orbit',
    ];

    /**
     * Peta warna aksen GDG untuk setiap Event Track.
     *
     * @var array<string, string>
     */
    public const TRACK_ACCENTS = [
        'CUBE-IT 2026: Main Event' => '#4285F4',
        'CUBE-IT 2026: Computing' => '#4285F4',
        'CUBE-IT 2026: Utility & Energy' => '#ECB200',
        'CUBE-IT 2026: Beyond Connectivity' => '#EA4335',
        'CUBE-IT 2026: Earth Orbit' => '#34A853',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_barang',
        'gambar',
        'nama_barang',
        'kategori',
        'event_terkait',
        'harga',
        'stok',
        'deskripsi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'stok' => 'integer',
        ];
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format($this->harga, 0, ',', '.');
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stok <= 0) {
            return self::STATUS_SOLD_OUT;
        }

        if ($this->stok <= self::LOW_STOCK_THRESHOLD) {
            return self::STATUS_LOW_STOCK;
        }

        return self::STATUS_AVAILABLE;
    }

    public function getStockBadgeClassAttribute(): string
    {
        return match ($this->stock_status) {
            self::STATUS_SOLD_OUT => 'badge-stock-out',
            self::STATUS_LOW_STOCK => 'badge-stock-low',
            default => 'badge-stock-ok',
        };
    }

    public function getTrackAccentAttribute(): string
    {
        $accents = EventTrack::accentMap();

        return $accents[$this->event_terkait] ?? '#4285F4';
    }

    /**
     * Filter katalog berdasarkan kata kunci pencarian.
     *
     * @param  Builder<Merchandise>  $query
     * @return Builder<Merchandise>
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $trimmed = trim((string) $keyword);

        if ($trimmed === '') {
            return $query;
        }

        $pattern = '%'.$trimmed.'%';

        return $query->where(function (Builder $subQuery) use ($pattern): void {
            $subQuery->where('nama_barang', 'like', $pattern)
                ->orWhere('id_barang', 'like', $pattern)
                ->orWhere('kategori', 'like', $pattern)
                ->orWhere('event_terkait', 'like', $pattern);
        });
    }

    /**
     * Filter katalog berdasarkan satu atau beberapa Event Track.
     *
     * @param  Builder<Merchandise>  $query
     * @param  list<string>  $tracks
     * @return Builder<Merchandise>
     */
    public function scopeForTracks(Builder $query, array $tracks): Builder
    {
        $cleanTracks = array_values(array_filter(
            array_map(static fn (string $item): string => trim($item), $tracks),
            static fn (string $item): bool => $item !== '',
        ));

        if ($cleanTracks === []) {
            return $query;
        }

        return $query->whereIn('event_terkait', $cleanTracks);
    }
}
