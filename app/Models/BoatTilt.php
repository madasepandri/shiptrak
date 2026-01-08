<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoatTilt extends Model
{
    protected $fillable = [
        'boat_id',
        'roll',
        'pitch',
        'yaw',
        'acc_x',
        'acc_y',
        'acc_z',
        'recorded_at',
    ];

    protected $casts = [
        'roll' => 'decimal:2',
        'pitch' => 'decimal:2',
        'yaw' => 'decimal:2',
        'acc_x' => 'decimal:4',
        'acc_y' => 'decimal:4',
        'acc_z' => 'decimal:4',
        'recorded_at' => 'datetime',
    ];

    /**
     * Get the boat that owns this tilt record
     */
    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }

    /**
     * Check if the tilt is in dangerous range (>30 degrees)
     */
    public function isDangerous(): bool
    {
        return abs((float) $this->roll) > 30 || abs((float) $this->pitch) > 30;
    }

    /**
     * Get the tilt severity level
     * 0 = safe, 1 = warning, 2 = danger
     */
    public function getSeverityLevel(): int
    {
        $maxTilt = max(abs((float) $this->roll), abs((float) $this->pitch));

        if ($maxTilt > 30) {
            return 2; // danger
        } elseif ($maxTilt > 15) {
            return 1; // warning
        }

        return 0; // safe
    }
}
