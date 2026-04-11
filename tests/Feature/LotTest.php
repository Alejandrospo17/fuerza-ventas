<?php

namespace Tests\Feature;

use App\Models\Lot;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LotTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_create_lot_with_duplicate_identifier(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/lots', [
            'name' => 'Lote Centro',
            'address' => 'Av. Reforma 100',
            'identifier' => 'LOT-001',
            'is_active' => true,
        ])->assertCreated();

        $response = $this->actingAs($user)->postJson('/api/lots', [
            'name' => 'Lote Norte',
            'address' => 'Av. Insurgentes 200',
            'identifier' => 'LOT-001',
            'is_active' => true,
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['identifier']);
    }

    public function test_cannot_delete_lot_with_assigned_vendors(): void
    {
        $user = User::factory()->create();

        $lot = Lot::create([
            'name' => 'Lote Centro',
            'address' => 'Av. Reforma 100',
            'identifier' => 'LOT-DELETE-01',
            'is_active' => true,
        ]);

        Vendor::create([
            'name' => 'Vendor Test',
            'lot_id' => $lot->id,
        ]);

        $response = $this->actingAs($user)->deleteJson("/api/lots/{$lot->id}");

        $response
            ->assertStatus(422)
            ->assertJson([
                'message' => 'No se puede eliminar el lote porque tiene vendedores asignados.',
            ]);

        $this->assertDatabaseHas('lots', [
            'id' => $lot->id,
        ]);
    }
}
