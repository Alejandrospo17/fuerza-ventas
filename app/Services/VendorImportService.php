<?php

namespace App\Services;

use App\Models\Lot;
use App\Models\Vendor;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class VendorImportService
{
    public function importFromApi(int $lotId): array
    {
        $lot = Lot::where('is_active', true)->findOrFail($lotId);

        $users = Cache::remember('vendors_jsonplaceholder_users', now()->addMinutes(30), function () {
            $response = Http::timeout(15)->get('https://jsonplaceholder.typicode.com/users');

            if (! $response->successful()) {
                throw new \Exception('No fue posible obtener los vendedores desde la API externa.');
            }

            return $response->json();
        });

        $imported = 0;

        foreach ($users as $user) {
            Vendor::updateOrCreate(
                ['external_id' => $user['id']],
                [
                    'name' => trim($user['name'] ?? 'Sin nombre'),
                    'username' => isset($user['username']) ? trim($user['username']) : null,
                    'email' => isset($user['email']) ? trim($user['email']) : null,
                    'phone' => isset($user['phone']) ? trim($user['phone']) : null,
                    'website' => isset($user['website']) ? trim($user['website']) : null,
                    'lot_id' => $lot->id,
                    'imported_at' => now(),
                ]
            );

            $imported++;
        }

        return [
            'lot' => $lot->only(['id', 'name', 'identifier']),
            'total_imported' => $imported,
            'cache_minutes' => 30,
        ];
    }

    public function clearImportCache(): void
    {
        Cache::forget('vendors_jsonplaceholder_users');
    }
}