<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Merchandise;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminMerchandiseTest extends TestCase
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

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.merchandises.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_with_username_and_logout(): void
    {
        $response = $this->post(route('admin.login.process'), [
            'username' => 'admin',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);

        $logoutResponse = $this->post(route('admin.logout'));
        $logoutResponse->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_admin_login_rejects_invalid_credentials(): void
    {
        $response = $this->from(route('admin.login'))->post(route('admin.login.process'), [
            'username' => 'admin',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_admin_can_perform_full_crud_on_merchandise(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.merchandises.index'))->assertOk();
        $this->get(route('admin.merchandises.create'))->assertOk();

        $fakeImage = UploadedFile::fake()->createWithContent(
            'hoodie.svg',
            '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100"></svg>',
        );

        $storeResponse = $this->post(route('admin.merchandises.store'), [
            'id_barang' => 'mrc-099',
            'nama_barang' => 'Hoodie Quantum Dev',
            'kategori' => 'Jaket',
            'event_terkait' => 'CUBE-IT 2026: Computing',
            'harga' => 275000,
            'stok' => 12,
            'deskripsi' => 'Hoodie eksklusif panitia.',
            'gambar' => $fakeImage,
        ]);

        $storeResponse->assertRedirect(route('admin.merchandises.index'));

        $created = Merchandise::where('id_barang', 'MRC-099')->firstOrFail();
        $uploadedFullPath = public_path(ltrim($created->gambar, '/'));
        $this->assertFileExists($uploadedFullPath);

        $this->get(route('admin.merchandises.show', $created))
            ->assertOk()
            ->assertSee('Hoodie Quantum Dev');

        $this->get(route('admin.merchandises.edit', $created))->assertOk();

        $updateResponse = $this->put(route('admin.merchandises.update', $created), [
            'id_barang' => 'MRC-099',
            'nama_barang' => 'Hoodie Quantum Dev V2',
            'kategori' => 'Jaket',
            'event_terkait' => 'CUBE-IT 2026: Computing',
            'harga' => 285000,
            'stok' => 3,
            'deskripsi' => 'Edisi revisi.',
        ]);

        $updateResponse->assertRedirect(route('admin.merchandises.index'));
        $this->assertDatabaseHas('merchandises', [
            'id' => $created->id,
            'nama_barang' => 'Hoodie Quantum Dev V2',
            'stok' => 3,
        ]);

        $deleteResponse = $this->delete(route('admin.merchandises.destroy', $created));
        $deleteResponse->assertRedirect(route('admin.merchandises.index'));
        $this->assertDatabaseMissing('merchandises', ['id' => $created->id]);
        $this->assertFileDoesNotExist($uploadedFullPath);
    }

    public function test_store_merchandise_validates_required_and_invalid_fields(): void
    {
        $this->actingAs($this->admin);

        $response = $this->from(route('admin.merchandises.create'))
            ->post(route('admin.merchandises.store'), [
                'id_barang' => '',
                'nama_barang' => '',
                'kategori' => 'Kategori Tidak Valid',
                'event_terkait' => 'Track Tidak Valid',
                'harga' => -1000,
                'stok' => -5,
            ]);

        $response->assertRedirect(route('admin.merchandises.create'));
        $response->assertSessionHasErrors([
            'id_barang',
            'nama_barang',
            'kategori',
            'event_terkait',
            'harga',
            'stok',
            'gambar',
        ]);
    }

    public function test_admin_can_export_merchandise_pdf_report(): void
    {
        Merchandise::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.merchandises.pdf'));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }
}
