<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApplicationDocument extends Model
{
    use HasFactory;

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_UPLOADED = 'uploaded';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REJECTED = 'rejected';

    // Category constants
    const CATEGORY_VEHICLE_RC = 'vehicle_rc';
    const CATEGORY_INSURANCE = 'insurance';
    const CATEGORY_PUCC = 'pucc';
    const CATEGORY_AADHAR = 'aadhar';
    const CATEGORY_VEHICLE_PHOTO = 'vehicle_photo';
    const CATEGORY_OWNER_PHOTO = 'owner_photo';
    const CATEGORY_DRIVER_PHOTO = 'driver_photo';
    const CATEGORY_TAX_RECEIPT = 'tax_receipt';
    const CATEGORY_CHASSIS_VIDEO = 'chassis_video';
    const CATEGORY_FITNESS_CERTIFICATE = 'fitness_certificate';
    const CATEGORY_GPS_CERTIFICATE = 'gps_certificate';
    const CATEGORY_SPEED_CONTROL_CERTIFICATE = 'speed_control_certificate';
    const CATEGORY_OLD_FITNESS_CERTIFICATE = 'old_fitness_certificate';
    const CATEGORY_CHASSIS_PHOTO = 'chassis_photo';

    // Vehicle photo labels
    const LABEL_FRONT = 'front';
    const LABEL_BACK = 'back';
    const LABEL_LEFT_SIDE = 'left_side';
    const LABEL_RIGHT_SIDE = 'right_side';

    protected $fillable = [
        'application_id',
        'category',
        'label',
        'original_filename',
        'stored_filename',
        'file_path',
        'file_type',
        'file_size',
        'status',
        'rejection_reason',
        'verified_at',
        'verified_by',
        'version',
        'parent_document_id',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'file_size' => 'integer',
        'version' => 'integer',
    ];

    /**
     * Get the application that owns the document.
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Get the user who verified the document.
     */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Get the previous versions of this document.
     */
    public function previousVersions(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class, 'parent_document_id')->orderBy('version', 'desc');
    }

    /**
     * Get the parent document (if this is a re-upload).
     */
    public function parentDocument(): BelongsTo
    {
        return $this->belongsTo(ApplicationDocument::class, 'parent_document_id');
    }

    /**
     * Check if the document is pending.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if the document is verified.
     */
    public function isVerified(): bool
    {
        return $this->status === self::STATUS_VERIFIED;
    }

    /**
     * Check if the document is rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Check if the document can be deleted.
     */
    public function canBeDeleted(): bool
    {
        return !$this->isVerified();
    }

    /**
     * Get all valid categories.
     */
    public static function getCategories(): array
    {
        return [
            self::CATEGORY_VEHICLE_RC,
            self::CATEGORY_INSURANCE,
            self::CATEGORY_PUCC,
            self::CATEGORY_AADHAR,
            self::CATEGORY_VEHICLE_PHOTO,
            self::CATEGORY_OWNER_PHOTO,
            self::CATEGORY_DRIVER_PHOTO,
            self::CATEGORY_TAX_RECEIPT,
            self::CATEGORY_CHASSIS_VIDEO,
            self::CATEGORY_FITNESS_CERTIFICATE,
            self::CATEGORY_GPS_CERTIFICATE,
            self::CATEGORY_SPEED_CONTROL_CERTIFICATE,
            self::CATEGORY_OLD_FITNESS_CERTIFICATE,
            self::CATEGORY_CHASSIS_PHOTO,
        ];
    }

    /**
     * Get all vehicle photo labels.
     */
    public static function getVehiclePhotoLabels(): array
    {
        return [
            self::LABEL_FRONT,
            self::LABEL_BACK,
            self::LABEL_LEFT_SIDE,
            self::LABEL_RIGHT_SIDE,
        ];
    }
}
