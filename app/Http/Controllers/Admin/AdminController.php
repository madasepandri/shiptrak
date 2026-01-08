<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Boat;
use App\Models\BoatPosition;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBoats = Boat::count();
        $activeBoats = Boat::where('is_active', true)->count();

        // Get all boats with their latest position and tilt
        $boats = Boat::with(['latestPosition', 'latestTilt'])
            ->where('is_active', true)
            ->get()
            ->map(function ($boat) {
                $severity = 0; // safe
    
                if ($boat->latestTilt) {
                    $roll = abs($boat->latestTilt->roll);
                    $pitch = abs($boat->latestTilt->pitch);

                    if ($roll > 30 || $pitch > 30) {
                        $severity = 2; // danger
                    } elseif ($roll > 15 || $pitch > 15) {
                        $severity = 1; // warning
                    }
                }

                $boat->severity = $severity;
                return $boat;
            });

        // Count warning and danger boats
        $warningBoats = $boats->where('severity', 1)->count();
        $dangerBoats = $boats->where('severity', 2)->count();

        return view('admin.dashboard', compact(
            'totalBoats',
            'activeBoats',
            'warningBoats',
            'dangerBoats',
            'boats'
        ));
    }

    /**
     * Get dashboard data for AJAX refresh
     */
    public function dashboardData()
    {
        $totalBoats = Boat::count();
        $activeBoats = Boat::where('is_active', true)->count();

        // Get all boats with their latest position and tilt
        $boats = Boat::with(['latestPosition', 'latestTilt'])
            ->where('is_active', true)
            ->get()
            ->map(function ($boat) {
                $severity = 0; // safe
    
                if ($boat->latestTilt) {
                    $roll = abs($boat->latestTilt->roll);
                    $pitch = abs($boat->latestTilt->pitch);

                    if ($roll > 30 || $pitch > 30) {
                        $severity = 2; // danger
                    } elseif ($roll > 15 || $pitch > 15) {
                        $severity = 1; // warning
                    }
                }

                // Create status badge HTML
                $statusBadge = match ($severity) {
                    2 => '<span class="badge badge-danger">🚨 Bahaya</span>',
                    1 => '<span class="badge badge-warning">⚠️ Peringatan</span>',
                    default => '<span class="badge badge-success">✅ Aman</span>',
                };

                return [
                    'id' => $boat->id,
                    'name' => $boat->name,
                    'position' => $boat->latestPosition
                        ? number_format($boat->latestPosition->latitude, 4) . '°, ' . number_format($boat->latestPosition->longitude, 4) . '°'
                        : null,
                    'speed' => $boat->latestPosition
                        ? number_format($boat->latestPosition->speed, 1) . ' kn'
                        : null,
                    'severity' => $severity,
                    'statusBadge' => $statusBadge,
                    'lastUpdate' => $boat->latestPosition
                        ? $boat->latestPosition->recorded_at->diffForHumans()
                        : null,
                ];
            });

        // Count warning and danger boats
        $warningBoats = $boats->where('severity', 1)->count();
        $dangerBoats = $boats->where('severity', 2)->count();

        return response()->json([
            'totalBoats' => $totalBoats,
            'activeBoats' => $activeBoats,
            'warningBoats' => $warningBoats,
            'dangerBoats' => $dangerBoats,
            'boats' => $boats->values(),
        ]);
    }

    /**
     * Show boats with warning status
     */
    public function warningsIndex()
    {
        $boats = Boat::with(['latestPosition', 'latestTilt'])
            ->where('is_active', true)
            ->get()
            ->filter(function ($boat) {
                if (!$boat->latestTilt)
                    return false;

                $roll = abs($boat->latestTilt->roll);
                $pitch = abs($boat->latestTilt->pitch);

                return ($roll > 15 && $roll <= 30) || ($pitch > 15 && $pitch <= 30);
            });

        return view('admin.boats.warnings', compact('boats'));
    }

    /**
     * Show boats with danger status
     */
    public function dangersIndex()
    {
        $boats = Boat::with(['latestPosition', 'latestTilt'])
            ->where('is_active', true)
            ->get()
            ->filter(function ($boat) {
                if (!$boat->latestTilt)
                    return false;

                $roll = abs($boat->latestTilt->roll);
                $pitch = abs($boat->latestTilt->pitch);

                return $roll > 30 || $pitch > 30;
            });

        return view('admin.boats.dangers', compact('boats'));
    }
}
