<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Merchandise;
use Database\Seeders\MerchandiseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_displays_seeded_merchandises_with_pagination(): void
    {
        $this->seed(MerchandiseSeeder::class);

        $defaultPage = $this->get(route('catalog.index'));
        $defaultPage->assertOk();
        $defaultPage->assertSee('Official Merchandise CUBE-IT 2026');
        $defaultPage->assertSee('MRC-001');
        $defaultPage->assertSee('MRC-007');
        $defaultPage->assertSee('Stok Menipis');
        $defaultPage->assertSee('Sold Out');

        $pageOne = $this->get(route('catalog.index', ['per_page' => 5]));
        $pageOne->assertOk();
        $pageOne->assertSee('MRC-001');
        $pageOne->assertSee('MRC-005');
        $pageOne->assertDontSee('MRC-007');

        $pageTwo = $this->get(route('catalog.index', ['per_page' => 5, 'page' => 2]));
        $pageTwo->assertOk();
        $pageTwo->assertSee('MRC-006');
        $pageTwo->assertSee('MRC-007');
        $pageTwo->assertDontSee('MRC-001');
    }

    public function test_public_catalog_can_filter_by_search_keyword(): void
    {
        $this->seed(MerchandiseSeeder::class);

        $response = $this->get(route('catalog.index', ['q' => 'Varsity']));

        $response->assertOk();
        $response->assertSee('MRC-003');
        $response->assertDontSee('MRC-001');
    }

    public function test_public_catalog_can_filter_by_event_track(): void
    {
        $this->seed(MerchandiseSeeder::class);

        $response = $this->get(route('catalog.index', [
            'track' => 'CUBE-IT 2026: Earth Orbit',
        ]));

        $response->assertOk();
        $response->assertSee('MRC-006');
        $response->assertDontSee('MRC-001');
    }

    public function test_public_catalog_supports_multiselect_tracks_via_ajax(): void
    {
        $this->seed(MerchandiseSeeder::class);

        $response = $this->withHeaders([
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'application/json',
        ])->get(route('catalog.index', [
            'tracks' => 'beyond-connectivity,earth-orbit',
        ]));

        $response->assertOk();
        $response->assertJsonPath('count', 2);
        $this->assertStringContainsString('MRC-002', (string) $response->json('html'));
        $this->assertStringContainsString('MRC-006', (string) $response->json('html'));
        $this->assertStringNotContainsString('MRC-001', (string) $response->json('html'));
    }

    public function test_merchandise_stock_status_accessor_evaluates_thresholds_correctly(): void
    {
        $soldOut = Merchandise::factory()->create(['stok' => 0]);
        $lowStock = Merchandise::factory()->create(['stok' => 4]);
        $available = Merchandise::factory()->create(['stok' => 25]);

        $this->assertSame(Merchandise::STATUS_SOLD_OUT, $soldOut->stock_status);
        $this->assertSame(Merchandise::STATUS_LOW_STOCK, $lowStock->stock_status);
        $this->assertSame(Merchandise::STATUS_AVAILABLE, $available->stock_status);
    }
}
