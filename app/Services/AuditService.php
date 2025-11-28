<?php

namespace App\Services;

use App\Models\AuditLog;

class AuditService
{
    /**
     * Log a login success event.
     */
    public function logLoginSuccess(int $userId, string $ip, array $details = []): void
    {
        AuditLog::log(AuditLog::ACTION_LOGIN_SUCCESS, $ip, $userId, $details);
    }

    /**
     * Log a login failure event.
     */
    public function logLoginFailed(string $ip, string $email): void
    {
        AuditLog::log(AuditLog::ACTION_LOGIN_FAILED, $ip, null, ['email' => $email]);
    }

    /**
     * Log a logout event.
     */
    public function logLogout(int $userId, string $ip): void
    {
        AuditLog::log(AuditLog::ACTION_LOGOUT, $ip, $userId);
    }

    /**
     * Log a password change event.
     */
    public function logPasswordChange(int $userId, string $ip): void
    {
        AuditLog::log(AuditLog::ACTION_PASSWORD_CHANGE, $ip, $userId);
    }

    /**
     * Log a password reset event.
     */
    public function logPasswordReset(int $userId, string $ip): void
    {
        AuditLog::log(AuditLog::ACTION_PASSWORD_RESET, $ip, $userId);
    }

    /**
     * Log a role change event.
     */
    public function logRoleChange(int $userId, string $ip, string $oldRole, string $newRole): void
    {
        AuditLog::log(AuditLog::ACTION_ROLE_CHANGE, $ip, $userId, [
            'old_role' => $oldRole,
            'new_role' => $newRole,
        ]);
    }

    /**
     * Log a profile update event.
     */
    public function logProfileUpdate(int $userId, string $ip, array $updatedFields): void
    {
        AuditLog::log(AuditLog::ACTION_PROFILE_UPDATE, $ip, $userId, [
            'updated_fields' => $updatedFields,
        ]);
    }

    /**
     * Log an email verification event.
     */
    public function logEmailVerified(int $userId, string $ip): void
    {
        AuditLog::log(AuditLog::ACTION_EMAIL_VERIFIED, $ip, $userId);
    }

    /**
     * Log an account creation event.
     */
    public function logAccountCreated(int $userId, string $ip, string $role): void
    {
        AuditLog::log(AuditLog::ACTION_ACCOUNT_CREATED, $ip, $userId, ['role' => $role]);
    }

    /**
     * Log an account suspension event.
     */
    public function logAccountSuspended(int $userId, string $ip, ?string $reason = null): void
    {
        AuditLog::log(AuditLog::ACTION_ACCOUNT_SUSPENDED, $ip, $userId, ['reason' => $reason]);
    }

    /**
     * Log an account activation event.
     */
    public function logAccountActivated(int $userId, string $ip): void
    {
        AuditLog::log(AuditLog::ACTION_ACCOUNT_ACTIVATED, $ip, $userId);
    }
}
