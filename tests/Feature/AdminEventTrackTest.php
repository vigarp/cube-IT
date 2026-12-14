<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\EventTrack;
use App\Models\Merchandise;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminEventTrackTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'username' => 'admin',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_admin_can_crud_event_tracks_and_cascade_name_updates(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.tracks.index'))->assertOk();

        $storeResponse = $this->post(route('admin.tracks.store'), [
            'name' => 'CUBE-IT 2026: Robotics',
            'short_name' => 'Robotics',
            'slug' => '',
            'slogan' => 'Autonomous machines built on campus.',
            'accent_color' => '#9333EA',
            'show_as_pillar' => '1',
            'sort_order' => 6,
        ]);

        $storeResponse->assertRedirect(route('admin.tracks.index'));
        $track = EventTrack::where('slug', 'robotics')->firstOrFail();

        $merch = Merchandise::factory()->create([
            'event_terkait' => $track->name,
        ]);

        $updateResponse = $this->put(route('admin.tracks.update', $track), [
            'name' => 'CUBE-IT 2026: Autonomous Robotics',
            'short_name' => 'Autonomous Robotics',
            'slug' => 'autonomous-robotics',
            'slogan' => 'Machines that never skip class.',
            'accent_color' => '#7C3AED',
            'show_as_pillar' => '1',
            'sort_order' => 6,
        ]);

        $updateResponse->assertRedirect(route('admin.tracks.index'));
        $this->assertDatabaseHas('merchandises', [
            'id' => $merch->id,
            'event_terkait' => 'CUBE-IT 2026: Autonomous Robotics',
        ]);

        $blockedDelete = $this->delete(route('admin.tracks.destroy', $track));
        $blockedDelete->assertRedirect(route('admin.tracks.index'));
        $blockedDelete->assertSessionHas('error');
        $this->assertDatabaseHas('event_tracks', ['id' => $track->id]);

        $merch->delete();

        $allowedDelete = $this->delete(route('admin.tracks.destroy', $track));
        $allowedDelete->assertRedirect(route('admin.tracks.index'));
        $this->assertDatabaseMissing('event_tracks', ['id' => $track->id]);
    }

    public function test_event_track_validation_rejects_invalid_input(): void
    {
        $this->actingAs($this->admin);

        $response = $this->from(route('admin.tracks.index'))
            ->post(route('admin.tracks.store'), [
                'name' => '',
                'short_name' => '',
                'accent_color' => 'invalid-color',
            ]);

        $response->assertRedirect(route('admin.tracks.index'));
        $response->assertSessionHasErrors(['name', 'short_name', 'accent_color']);
    }
}
