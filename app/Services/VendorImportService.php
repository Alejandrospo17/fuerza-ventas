<?php

namespace App\Services;

use App\Models\Lot;
use App\Models\Vendor;
use Illuminate\Support\Facades\Http;

class VendorImportService
{
    public function importFromApi(int $lotId): array
    {
        $lot = Lot::where('is_active', true)->findOrFail($lotId);

        $response = Http::timeout(15)->get('https://jsonplaceholder.typicode.com/users');

        if (! $response->successful()) {
            throw new \Exception('No fue posible obtener los vendedores desde la API externa.');
        }

        $users = $response->json();
        $imported = 0;

        foreach ($users as $user) {
            Vendor::updateOrCreate(
                ['external_id' => $user['id']],
                [
                    'name' => $user['name'] ?? null,
                    'username' => $user['username'] ?? null,
                    'email' => $user['email'] ?? null,
                    'phone' => $user['phone'] ?? null,
                    'website' => $user['website'] ?? null,
                    'lot_id' => $lot->id,
                    'imported_at' => now(),
                ]
            );

            $imported++;
        }

        return [
            'lot' => $lot->only(['id', 'name', 'identifier']),
            'total_imported' => $imported,
        ];
    }
}
