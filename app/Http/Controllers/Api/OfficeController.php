<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OfficeController extends Controller
{
    private GeoService $geoService;

    public function __construct(GeoService $geoService)
    {
        $this->geoService = $geoService;
    }

    public function findByCoordinates(Request $request): JsonResponse
    {
        $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
        ]);

        $lat = (float) $request->input('lat');
        $lng = (float) $request->input('lng');

        $office = $this->geoService->findOfficeByCoordinates($lat, $lng);

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'Офис продаж не найден для указанных координат',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $office->id,
                'name' => $office->name,
                'code' => $office->code,
                'address' => $office->address,
                'phone' => $office->phone,
                'email' => $office->email,
            ],
        ]);
    }
}

