<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Boat extends Model
{
    protected $fillable = [
        'device_id',
        'name',
        'owner',
        'registration_number',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get all positions for this boat
     */
    public function positions(): HasMany
    {
        return $this->hasMany(BoatPosition::class);
    }

    /**
     * Get the latest position for this boat
     */
    public function latestPosition(): HasOne
    {
        return $this->hasOne(BoatPosition::class)->latestOfMany('recorded_at');
    }

    /**
     * Get all tilt records for this boat
     */
    public function tilts(): HasMany
    {
        return $this->hasMany(BoatTilt::class);
    }

    /**
     * Get the latest tilt record for this boat
     */
    public function latestTilt(): HasOne
    {
        return $this->hasOne(BoatTilt::class)->latestOfMany('recorded_at');
    }

    /**
     * Scope to get only active boats
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
