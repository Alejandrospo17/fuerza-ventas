<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLotRequest;
use App\Http\Requests\UpdateLotRequest;
use App\Models\Lot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $lots = Lot::withCount('vendors')
            ->orderByDesc('id')
            ->get();

        return response()->json($lots);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLotRequest $request): JsonResponse
    {
        $lot = Lot::create([
            'name' => $request->name,
            'address' => $request->address,
            'identifier' => $request->identifier,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'message' => 'Lote creado correctamente.',
            'data' => $lot,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Lot $lot): JsonResponse
    {
        return response()->json($lot->load('vendors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLotRequest $request, Lot $lot): JsonResponse
    {
        $lot->update([
            'name' => $request->name,
            'address' => $request->address,
            'identifier' => $request->identifier,
            'is_active' => $request->boolean('is_active'),
        ]);

        return response()->json([
            'message' => 'Lote actualizado correctamente.',
            'data' => $lot,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lot $lot): JsonResponse
    {
        if ($lot->vendors()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el lote porque tiene vendedores asignados.',
            ], 422);
        }

        $lot->delete();

        return response()->json([
            'message' => 'Lote eliminado correctamente.',
        ]);
    }

    public function vendors(Lot $lot): JsonResponse
    {
        return response()->json([
            'lot' => $lot,
            'vendors' => $lot->vendors()->orderBy('name')->get(),
        ]);
    }
}
