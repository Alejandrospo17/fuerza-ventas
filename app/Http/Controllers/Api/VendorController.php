<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;
use App\Models\Vendor;
use App\Services\VendorImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VendorController extends Controller
{
    public function __construct(
        protected VendorImportService $vendorImportService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $vendors = Vendor::with('lot')
            ->orderByDesc('id')
            ->get();

        return response()->json($vendors);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVendorRequest $request): JsonResponse
    {
        $vendor = Vendor::create($request->validated());

        return response()->json([
            'message' => 'Vendedor creado correctamente.',
            'data' => $vendor->load('lot'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Vendor $vendor): JsonResponse
    {
        return response()->json($vendor->load('lot'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVendorRequest $request, Vendor $vendor): JsonResponse
    {
        $vendor->update($request->validated());

        return response()->json([
            'message' => 'Vendedor actualizado correctamente.',
            'data' => $vendor->load('lot'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vendor $vendor): JsonResponse
    {
        $vendor->delete();

        return response()->json([
            'message' => 'Vendedor eliminado correctamente.',
        ]);
    }

    public function import(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lot_id' => [
                'required',
                'integer',
                Rule::exists('lots', 'id')->where(fn($query) => $query->where('is_active', true)),
            ],
        ]);

        $result = $this->vendorImportService->importFromApi($validated['lot_id']);

        return response()->json([
            'message' => 'Vendedores importados correctamente.',
            'data' => $result,
        ]);
    }
}
