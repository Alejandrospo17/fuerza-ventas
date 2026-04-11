<?php

namespace Tests\Feature;

use App\Models\Lot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_create_vendor_with_inactive_lot(): void
    {
        $user = User::factory()->create();

        $lot = Lot::create([
            'name' => 'Lote Inactivo',
            'address' => 'Calle 123',
            'identifier' => 'LOT-INACTIVE-01',
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)->postJson('/api/vendors', [
            'name' => 'Vendor Test',
            'lot_id' => $lot->id,
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['lot_id']);
    }
}
