<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        // Basic Information
        'vehicle_rc',
        'insurance_policy',
        'insurance_expiry',
        'pucc_number',
        'pucc_expiry',
        'aadhar_number',
        // Ownership Details
        'owner_name',
        'driver_name',
        'co_owner_name',
        'mobile_number',
        'email',
        'location',
        // Vehicle Details
        'city',
        'state',
        'vehicle_number',
        'chassis_number',
        'engine_number',
        'registration_form_number',
        'tax_receipt_number',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'insurance_expiry' => 'date',
        'pucc_expiry' => 'date',
    ];

    /**
     * Get the application that owns the vehicle details.
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Get the list of required fields for submission.
     */
    public static function getRequiredFields(): array
    {
        return [
            'vehicle_rc',
            'insurance_policy',
            'pucc_number',
            'aadhar_number',
            'owner_name',
            'mobile_number',
            'location',
            'city',
            'state',
            'vehicle_number',
            'chassis_number',
            'engine_number',
        ];
    }
}
