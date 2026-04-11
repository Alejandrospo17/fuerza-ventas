<?php

namespace Tests\Feature;

use App\Models\Lot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class VendorImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_import_vendors_from_external_api(): void
    {
        Cache::flush();

        Http::fake([
            'https://jsonplaceholder.typicode.com/users' => Http::response([
                [
                    'id' => 1,
                    'name' => 'Leanne Graham',
                    'username' => 'Bret',
                    'email' => 'leanne@example.com',
                    'phone' => '123456789',
                    'website' => 'leanne.com',
                ],
                [
                    'id' => 2,
                    'name' => 'Ervin Howell',
                    'username' => 'Antonette',
                    'email' => 'ervin@example.com',
                    'phone' => '987654321',
                    'website' => 'ervin.com',
                ],
            ], 200),
        ]);

        $user = User::factory()->create();

        $lot = Lot::create([
            'name' => 'Lote Importación',
            'address' => 'Av. Central 500',
            'identifier' => 'LOT-IMPORT-01',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->postJson('/api/vendors/import', [
            'lot_id' => $lot->id,
        ]);

        $response
            ->assertStatus(200)
            ->assertJsonFragment([
                'message' => 'Vendedores importados correctamente.',
            ]);

        $this->assertDatabaseHas('vendors', [
            'external_id' => 1,
            'name' => 'Leanne Graham',
            'lot_id' => $lot->id,
        ]);

        $this->assertDatabaseHas('vendors', [
            'external_id' => 2,
            'name' => 'Ervin Howell',
            'lot_id' => $lot->id,
        ]);
    }
}
