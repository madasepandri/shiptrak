<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoatPosition extends Model
{
    protected $fillable = [
        'boat_id',
        'latitude',
        'longitude',
        'altitude',
        'speed',
        'heading',
        'satellites',
        'recorded_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'altitude' => 'decimal:2',
        'speed' => 'decimal:2',
        'heading' => 'decimal:2',
        'satellites' => 'integer',
        'recorded_at' => 'datetime',
    ];

    /**
     * Get the boat that owns this position
     */
    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }
}
