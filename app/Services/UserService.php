<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService
{
    protected TokenService $tokenService;

    public function __construct(TokenService $tokenService)
    {
        $this->tokenService = $tokenService;
    }

    /**
     * Create a new user.
     */
    public function create(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'], // Will be hashed by model cast
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'role' => $data['role'] ?? User::ROLE_CUSTOMER,
            'status' => $data['status'] ?? User::STATUS_PENDING,
            'partner_id' => $data['partner_id'] ?? null,
        ]);

        // Log account creation
        AuditLog::log(
            AuditLog::ACTION_ACCOUNT_CREATED,
            request()->ip(),
            $user->id,
            ['role' => $user->role]
        );

        return $user;
    }

    /**
     * Update user profile.
     */
    public function update(User $user, array $data): User
    {
        $allowedFields = ['name', 'phone', 'address', 'state_id', 'district_id', 'pincode'];
        $updateData = array_intersect_key($data, array_flip($allowedFields));

        // Check if profile is complete for customers
        if ($user->isCustomer()) {
            $requiredFields = ['name', 'phone', 'address', 'state_id', 'district_id', 'pincode'];
            $isComplete = true;
            foreach ($requiredFields as $field) {
                if (empty($updateData[$field] ?? $user->$field)) {
                    $isComplete = false;
                    break;
                }
            }
            $updateData['profile_completed'] = $isComplete;
        }

        $user->update($updateData);

        AuditLog::log(
            AuditLog::ACTION_PROFILE_UPDATE,
            request()->ip(),
            $user->id,
            ['updated_fields' => array_keys($updateData)]
        );

        return $user->fresh();
    }

    /**
     * Find user by email.
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Verify user email.
     */
    public function verifyEmail(User $user): void
    {
        $user->update([
            'email_verified_at' => now(),
            'email_verified' => true,
            'status' => User::STATUS_ACTIVE,
        ]);

        AuditLog::log(
            AuditLog::ACTION_EMAIL_VERIFIED,
            request()->ip(),
            $user->id
        );
    }

    /**
     * Update user password.
     */
    public function updatePassword(User $user, string $password): void
    {
        $user->update([
            'password' => $password, // Will be hashed by model cast
        ]);

        AuditLog::log(
            AuditLog::ACTION_PASSWORD_CHANGE,
            request()->ip(),
            $user->id
        );
    }

    /**
     * Assign role to user.
     */
    public function assignRole(User $user, string $role, ?int $partnerId = null): void
    {
        $oldRole = $user->role;

        $user->update([
            'role' => $role,
            'partner_id' => $partnerId,
        ]);

        AuditLog::log(
            AuditLog::ACTION_ROLE_CHANGE,
            request()->ip(),
            $user->id,
            ['old_role' => $oldRole, 'new_role' => $role]
        );
    }

    /**
     * Update user status.
     */
    public function updateStatus(User $user, string $status): void
    {
        $oldStatus = $user->status;
        $user->update(['status' => $status]);

        $action = match ($status) {
            User::STATUS_SUSPENDED => AuditLog::ACTION_ACCOUNT_SUSPENDED,
            User::STATUS_ACTIVE => AuditLog::ACTION_ACCOUNT_ACTIVATED,
            default => AuditLog::ACTION_PROFILE_UPDATE,
        };

        AuditLog::log(
            $action,
            request()->ip(),
            $user->id,
            ['old_status' => $oldStatus, 'new_status' => $status]
        );
    }

    /**
     * Check if email exists.
     */
    public function emailExists(string $email): bool
    {
        return User::where('email', $email)->exists();
    }

    /**
     * Validate password strength.
     */
    public function validatePasswordStrength(string $password): array
    {
        $errors = [];

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter.';
        }

        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter.';
        }

        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number.';
        }

        return $errors;
    }

    /**
     * Verify current password.
     */
    public function verifyCurrentPassword(User $user, string $password): bool
    {
        return Hash::check($password, $user->password);
    }
}
