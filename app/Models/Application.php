<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    use HasFactory;

    // Status constants
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_VERIFIED = 'verified';
    const STATUS_COMPLETED = 'completed';
    const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'customer_id',
        'assigned_to',
        'reference_number',
        'status',
        'submitted_at',
        'completed_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the customer that owns the application.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get the processor assigned to the application.
     */
    public function assignedProcessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the vehicle details for the application.
     */
    public function vehicleDetail(): HasOne
    {
        return $this->hasOne(VehicleDetail::class);
    }

    /**
     * Get the documents for the application.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    /**
     * Get the status history for the application.
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class)->orderBy('created_at', 'asc');
    }

    /**
     * Add a status history entry.
     */
    public function addStatusHistory(string $toStatus, ?string $notes = null): void
    {
        $this->statusHistory()->create([
            'from_status' => $this->status,
            'to_status' => $toStatus,
            'notes' => $notes,
            'changed_by' => auth()->id(),
        ]);
    }

    /**
     * Check if the application is in draft status.
     */
    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    /**
     * Check if the application can be edited.
     */
    public function canBeEdited(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    /**
     * Check if the application can be submitted.
     */
    public function canBeSubmitted(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    /**
     * Get all valid statuses.
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_DRAFT,
            self::STATUS_SUBMITTED,
            self::STATUS_UNDER_REVIEW,
            self::STATUS_VERIFIED,
            self::STATUS_COMPLETED,
            self::STATUS_REJECTED,
        ];
    }

    /**
     * Get the completion percentage of the application.
     */
    public function getCompletionPercentageAttribute(): int
    {
        $total = 0;
        $completed = 0;

        // Vehicle details (50%)
        $total += 50;
        if ($this->vehicleDetail) {
            $fields = ['vehicle_rc', 'vehicle_number', 'owner_name', 'mobile_number', 'chassis_number', 'engine_number'];
            $filledFields = 0;
            foreach ($fields as $field) {
                if (!empty($this->vehicleDetail->$field)) {
                    $filledFields++;
                }
            }
            $completed += (int) (($filledFields / count($fields)) * 50);
        }

        // Documents (50%)
        $total += 50;
        $requiredDocs = 6; // vehicle_rc, insurance, pucc, aadhar, owner_photo, vehicle_photo
        $uploadedDocs = $this->documents()->whereNull('parent_document_id')->count();
        $completed += (int) (min($uploadedDocs / $requiredDocs, 1) * 50);

        return $total > 0 ? (int) (($completed / $total) * 100) : 0;
    }
}
