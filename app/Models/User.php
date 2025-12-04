<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * User roles enum values
     */
    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_PARTNER = 'partner';
    public const ROLE_ADMIN_STATE = 'admin_state';
    public const ROLE_ADMIN_DISTRICT = 'admin_district';
    public const ROLE_DOCUMENT_PROCESSOR = 'document_processor';
    public const ROLE_BILLING_MANAGER = 'billing_manager';
    public const ROLE_ACCESSORIES_MANAGER = 'accessories_manager';
    // Accessory Section Roles (under Accessories Manager)
    public const ROLE_SECTION_FITNESS = 'section_fitness';
    public const ROLE_SECTION_GPS = 'section_gps';
    public const ROLE_SECTION_SPEED_CAM = 'section_speed_cam';
    public const ROLE_SECTION_REFLECTIVE_TAPE = 'section_reflective_tape';
    public const ROLE_SECTION_FIRE_CYLINDER = 'section_fire_cylinder';
    public const ROLE_SECTION_FIRST_AID = 'section_first_aid';
    public const ROLE_CUSTOMER = 'customer';

    /**
     * User status enum values
     */
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_PENDING = 'pending';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'partner_id',
        'state_id',
        'district_id',
        'phone',
        'address',
        'location',
        'city',
        'pincode',
        'profile_completed',
        'email_verified_at',
        'email_verified',
        'last_login_at',
        'last_login_ip',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_verified' => 'boolean',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the admin that owns this user.
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'partner_id');
    }

    /**
     * Get users under this admin.
     */
    public function teamMembers(): HasMany
    {
        return $this->hasMany(User::class, 'partner_id');
    }

    /**
     * Get the state assigned to this user (for Admins).
     */
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Get the district assigned to this user (for Admins).
     */
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    /**
     * Get applications for this customer.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'customer_id');
    }

    /**
     * Get the role model for this user.
     */
    public function roleModel(): ?Role
    {
        return Role::where('name', $this->role)->first();
    }

    /**
     * Get all permissions for this user through their role.
     */
    public function getPermissions(): array
    {
        $role = $this->roleModel();
        return $role ? $role->permissions->pluck('name')->toArray() : [];
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    /**
     * Check if user has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->getPermissions());
    }

    /**
     * Check if user has any of the given permissions.
     */
    public function hasAnyPermission(array $permissions): bool
    {
        return !empty(array_intersect($permissions, $this->getPermissions()));
    }

    /**
     * Check if user account is active.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Check if user email is verified.
     * Returns true if either email_verified_at is set OR email_verified is 1
     */
    public function isVerified(): bool
    {
        return $this->email_verified_at !== null || $this->email_verified == 1;
    }

    /**
     * Check if user is a super admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    /**
     * Check if user is a partner.
     */
    public function isPartner(): bool
    {
        return $this->role === self::ROLE_PARTNER;
    }

    /**
     * Check if user is a state admin.
     */
    public function isAdminState(): bool
    {
        return $this->role === self::ROLE_ADMIN_STATE;
    }

    /**
     * Check if user is a district admin.
     */
    public function isAdminDistrict(): bool
    {
        return $this->role === self::ROLE_ADMIN_DISTRICT;
    }

    /**
     * Check if user is any type of admin (state or district).
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN_STATE, self::ROLE_ADMIN_DISTRICT]);
    }

    /**
     * Check if user is a customer.
     */
    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    /**
     * Get the dashboard route for this user based on role.
     */
    public function getDashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => 'admin.dashboard',
            self::ROLE_PARTNER => 'admin.dashboard',
            self::ROLE_ADMIN_STATE => 'state-admin.dashboard',
            self::ROLE_ADMIN_DISTRICT => 'district-admin.dashboard',
            self::ROLE_DOCUMENT_PROCESSOR => 'processor.dashboard',
            self::ROLE_BILLING_MANAGER => 'billing.dashboard',
            self::ROLE_ACCESSORIES_MANAGER => 'accessories.dashboard',
            self::ROLE_SECTION_FITNESS,
            self::ROLE_SECTION_GPS,
            self::ROLE_SECTION_SPEED_CAM,
            self::ROLE_SECTION_REFLECTIVE_TAPE,
            self::ROLE_SECTION_FIRE_CYLINDER,
            self::ROLE_SECTION_FIRST_AID => 'section.dashboard',
            self::ROLE_CUSTOMER => 'customer.dashboard',
            default => 'dashboard',
        };
    }

    /**
     * Check if user is an accessory section role.
     */
    public function isAccessorySection(): bool
    {
        return in_array($this->role, self::getAccessorySectionRoles());
    }

    /**
     * Get all accessory section roles.
     */
    public static function getAccessorySectionRoles(): array
    {
        return [
            self::ROLE_SECTION_FITNESS,
            self::ROLE_SECTION_GPS,
            self::ROLE_SECTION_SPEED_CAM,
            self::ROLE_SECTION_REFLECTIVE_TAPE,
            self::ROLE_SECTION_FIRE_CYLINDER,
            self::ROLE_SECTION_FIRST_AID,
        ];
    }

    /**
     * Get all available roles.
     */
    public static function getAllRoles(): array
    {
        return [
            self::ROLE_SUPER_ADMIN,
            self::ROLE_PARTNER,
            self::ROLE_ADMIN_STATE,
            self::ROLE_ADMIN_DISTRICT,
            self::ROLE_DOCUMENT_PROCESSOR,
            self::ROLE_BILLING_MANAGER,
            self::ROLE_ACCESSORIES_MANAGER,
            self::ROLE_SECTION_FITNESS,
            self::ROLE_SECTION_GPS,
            self::ROLE_SECTION_SPEED_CAM,
            self::ROLE_SECTION_REFLECTIVE_TAPE,
            self::ROLE_SECTION_FIRE_CYLINDER,
            self::ROLE_SECTION_FIRST_AID,
            self::ROLE_CUSTOMER,
        ];
    }

    /**
     * Get all available statuses.
     */
    public static function getAllStatuses(): array
    {
        return [
            self::STATUS_ACTIVE,
            self::STATUS_INACTIVE,
            self::STATUS_SUSPENDED,
            self::STATUS_PENDING,
        ];
    }
}
