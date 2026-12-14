<?php

namespace Tests\Feature;

use App\Models\DataSaranaPrasarana;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DataSaranaPrasaranaTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_is_accessible(): void
    {
        $this->get('/')->assertOk()->assertSee('Informasi Sarana');
    }

    public function test_admin_routes_require_login(): void
    {
        $this->get('/admin/sarana')->assertRedirect('/login');
    }

    public function test_login_uses_username_and_password(): void
    {
        $user = User::factory()->create([
            'username' => 'pengelola',
            'password' => 'rahasia123',
        ]);

        $this->post('/login', [
            'username' => 'pengelola',
            'password' => 'rahasia123',
        ])->assertRedirect('/admin/sarana');

        $this->assertAuthenticatedAs($user);
    }

    public function test_crud_and_validation_work(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['username' => 'admin']);

        $this->actingAs($user)
            ->post('/admin/sarana', [
                'id_sarana' => '',
                'nama_sarana' => '',
            ])
            ->assertSessionHasErrors(['id_sarana', 'gambar', 'nama_sarana', 'jenis', 'kondisi', 'lokasi']);

        $response = $this->actingAs($user)->post('/admin/sarana', [
            'id_sarana' => 'SR-001',
            'gambar' => UploadedFile::fake()->image('gedung.jpg'),
            'nama_sarana' => 'Gedung Utama',
            'jenis' => 'Gedung',
            'kondisi' => 'Baik',
            'lokasi' => 'Gedung A',
        ]);

        $response->assertRedirect('/admin/sarana');
        $item = DataSaranaPrasarana::first();
        $this->assertNotNull($item);
        Storage::disk('public')->assertExists($item->gambar);

        $this->actingAs($user)->put("/admin/sarana/{$item->id}", [
            'id_sarana' => 'SR-001',
            'nama_sarana' => 'Gedung Utama Revisi',
            'jenis' => 'Gedung',
            'kondisi' => 'Rusak Ringan',
            'lokasi' => 'Gedung B',
        ])->assertRedirect('/admin/sarana');

        $this->assertDatabaseHas('data_sarana_prasaranas', [
            'nama_sarana' => 'Gedung Utama Revisi',
            'kondisi' => 'Rusak Ringan',
        ]);

        $this->actingAs($user)->delete("/admin/sarana/{$item->id}")
            ->assertRedirect('/admin/sarana');
        $this->assertDatabaseMissing('data_sarana_prasaranas', ['id' => $item->id]);
    }

    public function test_pdf_export_returns_pdf(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/laporan/pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

}
