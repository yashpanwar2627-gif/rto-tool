<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the districts for the state.
     */
    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }

    /**
     * Get only active districts.
     */
    public function activeDistricts(): HasMany
    {
        return $this->hasMany(District::class)->where('is_active', true);
    }

    /**
     * Get users belonging to this state.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
