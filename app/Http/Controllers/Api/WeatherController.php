<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OpenWeatherService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class WeatherController extends Controller
{
    protected OpenWeatherService $weatherService;

    public function __construct(OpenWeatherService $weatherService)
    {
        $this->weatherService = $weatherService;
    }

    /**
     * Get weather for a specific location
     * GET /api/weather?lat={lat}&lon={lon}
     */
    public function getWeather(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'lat' => 'required|numeric|between:-90,90',
            'lon' => 'required|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $lat = (float) $request->input('lat');
        $lon = (float) $request->input('lon');

        $weather = $this->weatherService->getCurrentWeather($lat, $lon);

        if (!$weather) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch weather data',
            ], 503);
        }

        // Add icon URL
        $weather['icon_url'] = $this->weatherService->getIconUrl($weather['icon']);

        return response()->json([
            'success' => true,
            'data' => $weather,
        ]);
    }
}
