<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Boat;
use App\Models\BoatPosition;
use App\Models\BoatTilt;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class BoatDataController extends Controller
{
    /**
     * Store incoming data from ESP32
     * POST /api/boats/data
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_id' => 'required|string|max:50',
            'gps' => 'required|array',
            'gps.lat' => 'required|numeric|between:-90,90',
            'gps.lon' => 'required|numeric|between:-180,180',
            'gps.alt' => 'nullable|numeric',
            'gps.speed' => 'nullable|numeric|min:0',
            'gps.heading' => 'nullable|numeric|between:0,360',
            'gps.satellites' => 'nullable|integer|min:0',
            'tilt' => 'required|array',
            'tilt.roll' => 'required|numeric',
            'tilt.pitch' => 'required|numeric',
            'tilt.yaw' => 'required|numeric',
            'tilt.acc_x' => 'nullable|numeric',
            'tilt.acc_y' => 'nullable|numeric',
            'tilt.acc_z' => 'nullable|numeric',
            'timestamp' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Find or create boat
            $boat = Boat::firstOrCreate(
                ['device_id' => $request->input('device_id')],
                [
                    'name' => 'Kapal ' . $request->input('device_id'),
                    'is_active' => true,
                ]
            );

            // Determine timestamp
            $recordedAt = $request->input('timestamp')
                ? Carbon::createFromTimestamp($request->input('timestamp'))
                : Carbon::now();

            // Store GPS position
            $position = BoatPosition::create([
                'boat_id' => $boat->id,
                'latitude' => $request->input('gps.lat'),
                'longitude' => $request->input('gps.lon'),
                'altitude' => $request->input('gps.alt'),
                'speed' => $request->input('gps.speed'),
                'heading' => $request->input('gps.heading'),
                'satellites' => $request->input('gps.satellites'),
                'recorded_at' => $recordedAt,
            ]);

            // Store tilt data
            $tilt = BoatTilt::create([
                'boat_id' => $boat->id,
                'roll' => $request->input('tilt.roll'),
                'pitch' => $request->input('tilt.pitch'),
                'yaw' => $request->input('tilt.yaw'),
                'acc_x' => $request->input('tilt.acc_x', 0),
                'acc_y' => $request->input('tilt.acc_y', 0),
                'acc_z' => $request->input('tilt.acc_z', 0),
                'recorded_at' => $recordedAt,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data received successfully',
                'boat_id' => $boat->id,
                'position_id' => $position->id,
                'tilt_id' => $tilt->id,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to store data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all active boats with their latest position
     * GET /api/boats
     */
    public function index(): JsonResponse
    {
        $boats = Boat::active()
            ->with(['latestPosition', 'latestTilt'])
            ->get()
            ->map(function ($boat) {
                return [
                    'id' => $boat->id,
                    'device_id' => $boat->device_id,
                    'name' => $boat->name,
                    'owner' => $boat->owner,
                    'registration_number' => $boat->registration_number,
                    'position' => $boat->latestPosition ? [
                        'latitude' => (float) $boat->latestPosition->latitude,
                        'longitude' => (float) $boat->latestPosition->longitude,
                        'altitude' => (float) $boat->latestPosition->altitude,
                        'speed' => (float) $boat->latestPosition->speed,
                        'heading' => (float) $boat->latestPosition->heading,
                        'satellites' => $boat->latestPosition->satellites,
                        'recorded_at' => $boat->latestPosition->recorded_at?->toIso8601String(),
                    ] : null,
                    'tilt' => $boat->latestTilt ? [
                        'roll' => (float) $boat->latestTilt->roll,
                        'pitch' => (float) $boat->latestTilt->pitch,
                        'yaw' => (float) $boat->latestTilt->yaw,
                        'severity' => $boat->latestTilt->getSeverityLevel(),
                        'recorded_at' => $boat->latestTilt->recorded_at?->toIso8601String(),
                    ] : null,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $boats,
        ]);
    }

    /**
     * Get latest data for a specific boat
     * GET /api/boats/{id}/latest
     */
    public function latest(int $id): JsonResponse
    {
        $boat = Boat::with(['latestPosition', 'latestTilt'])->find($id);

        if (!$boat) {
            return response()->json([
                'success' => false,
                'message' => 'Boat not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $boat->id,
                'device_id' => $boat->device_id,
                'name' => $boat->name,
                'owner' => $boat->owner,
                'registration_number' => $boat->registration_number,
                'position' => $boat->latestPosition ? [
                    'latitude' => (float) $boat->latestPosition->latitude,
                    'longitude' => (float) $boat->latestPosition->longitude,
                    'altitude' => (float) $boat->latestPosition->altitude,
                    'speed' => (float) $boat->latestPosition->speed,
                    'heading' => (float) $boat->latestPosition->heading,
                    'satellites' => $boat->latestPosition->satellites,
                    'recorded_at' => $boat->latestPosition->recorded_at?->toIso8601String(),
                ] : null,
                'tilt' => $boat->latestTilt ? [
                    'roll' => (float) $boat->latestTilt->roll,
                    'pitch' => (float) $boat->latestTilt->pitch,
                    'yaw' => (float) $boat->latestTilt->yaw,
                    'acc_x' => (float) $boat->latestTilt->acc_x,
                    'acc_y' => (float) $boat->latestTilt->acc_y,
                    'acc_z' => (float) $boat->latestTilt->acc_z,
                    'severity' => $boat->latestTilt->getSeverityLevel(),
                    'is_dangerous' => $boat->latestTilt->isDangerous(),
                    'recorded_at' => $boat->latestTilt->recorded_at?->toIso8601String(),
                ] : null,
            ],
        ]);
    }

    /**
     * Get position history for a specific boat
     * GET /api/boats/{id}/history
     */
    public function history(int $id, Request $request): JsonResponse
    {
        $boat = Boat::find($id);

        if (!$boat) {
            return response()->json([
                'success' => false,
                'message' => 'Boat not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'limit' => 'nullable|integer|min:1|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $query = $boat->positions()->orderBy('recorded_at', 'desc');

        if ($request->has('start_date')) {
            $query->where('recorded_at', '>=', Carbon::parse($request->input('start_date')));
        }

        if ($request->has('end_date')) {
            $query->where('recorded_at', '<=', Carbon::parse($request->input('end_date'))->endOfDay());
        }

        $limit = $request->input('limit', 100);
        $positions = $query->limit($limit)->get();

        return response()->json([
            'success' => true,
            'data' => [
                'boat' => [
                    'id' => $boat->id,
                    'name' => $boat->name,
                    'device_id' => $boat->device_id,
                ],
                'positions' => $positions->map(function ($pos) {
                    return [
                        'latitude' => (float) $pos->latitude,
                        'longitude' => (float) $pos->longitude,
                        'speed' => (float) $pos->speed,
                        'heading' => (float) $pos->heading,
                        'recorded_at' => $pos->recorded_at?->toIso8601String(),
                    ];
                }),
            ],
        ]);
    }
}
