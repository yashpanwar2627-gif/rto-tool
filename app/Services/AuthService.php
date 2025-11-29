<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthService
{
    /**
     * Maximum failed login attempts before lockout.
     */
    protected int $maxAttempts = 5;

    /**
     * Lockout duration in minutes.
     */
    protected int $lockoutMinutes = 15;

    /**
     * Remember me session duration in minutes (30 days).
     */
    protected int $rememberDuration = 43200;

    /**
     * Attempt to authenticate a user.
     */
    public function attempt(array $credentials, bool $remember = false): array
    {
        $email = $credentials['email'];
        $password = $credentials['password'];
        $ip = request()->ip();

        // Check if account is locked
        if ($this->isAccountLocked($email)) {
            return [
                'success' => false,
                'message' => 'Too many failed attempts. Please try again in 15 minutes.',
                'code' => 'AUTH_005',
            ];
        }

        // Find user by email
        $user = User::where('email', $email)->first();

        // Validate credentials
        if (!$user || !$this->validateCredentials($user, $password)) {
            $this->recordLoginAttempt($email, false, $ip);
            
            return [
                'success' => false,
                'message' => 'Invalid email or password.',
                'code' => 'AUTH_001',
            ];
        }

        // Check account status
        $statusCheck = $this->checkAccountStatus($user);
        if (!$statusCheck['allowed']) {
            $this->recordLoginAttempt($email, false, $ip);
            
            return [
                'success' => false,
                'message' => $statusCheck['message'],
                'code' => $statusCheck['code'],
                'resend_verification' => $statusCheck['resend_verification'] ?? false,
            ];
        }

        // Create session
        $this->createSession($user, $remember);
        $this->recordLoginAttempt($email, true, $ip);

        // Log successful login
        AuditLog::log(
            AuditLog::ACTION_LOGIN_SUCCESS,
            $ip,
            $user->id,
            ['remember' => $remember]
        );

        // Update last login info
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $ip,
        ]);

        return [
            'success' => true,
            'user' => $user,
            'redirect' => route($user->getDashboardRoute()),
        ];
    }

    /**
     * Validate user credentials.
     */
    public function validateCredentials(User $user, string $password): bool
    {
        return Hash::check($password, $user->password);
    }

    /**
     * Create a session for the user.
     */
    public function createSession(User $user, bool $remember): void
    {
        // Regenerate session ID to prevent session fixation
        Session::regenerate();

        // Log the user in
        Auth::login($user, $remember);

        // Set session lifetime based on remember me
        if ($remember) {
            config(['session.lifetime' => $this->rememberDuration]);
        }
    }

    /**
     * Destroy the current session.
     */
    public function destroySession(): void
    {
        $user = Auth::user();
        $ip = request()->ip();

        if ($user) {
            AuditLog::log(
                AuditLog::ACTION_LOGOUT,
                $ip,
                $user->id
            );
        }

        Auth::logout();
        Session::invalidate();
        Session::regenerateToken();
    }

    /**
     * Check if user account status allows login.
     */
    public function checkAccountStatus(User $user): array
    {
        // Check email verification
        if (!$user->isVerified()) {
            return [
                'allowed' => false,
                'message' => 'Please verify your email address before logging in.',
                'code' => 'AUTH_002',
                'resend_verification' => true,
            ];
        }

        // If email is verified but status is pending, auto-activate the account
        if ($user->status === User::STATUS_PENDING && $user->isVerified()) {
            $user->update(['status' => User::STATUS_ACTIVE]);
            $user->refresh();
        }

        // Check account status
        return match ($user->status) {
            User::STATUS_ACTIVE => [
                'allowed' => true,
            ],
            User::STATUS_SUSPENDED => [
                'allowed' => false,
                'message' => 'Your account has been suspended. Please contact support.',
                'code' => 'AUTH_003',
            ],
            User::STATUS_INACTIVE => [
                'allowed' => false,
                'message' => 'Your account is inactive. Please contact support.',
                'code' => 'AUTH_004',
            ],
            User::STATUS_PENDING => [
                'allowed' => false,
                'message' => 'Your account is pending activation.',
                'code' => 'AUTH_002',
                'resend_verification' => true,
            ],
            default => [
                'allowed' => false,
                'message' => 'Unable to log in. Please contact support.',
                'code' => 'AUTH_001',
            ],
        };
    }

    /**
     * Record a login attempt.
     */
    public function recordLoginAttempt(string $email, bool $success, string $ip): void
    {
        LoginAttempt::record($email, $ip, $success);

        if (!$success) {
            AuditLog::log(
                AuditLog::ACTION_LOGIN_FAILED,
                $ip,
                null,
                ['email' => $email]
            );
        }
    }

    /**
     * Check if an account is locked due to too many failed attempts.
     */
    public function isAccountLocked(string $email): bool
    {
        return LoginAttempt::isLockedOut($email, $this->maxAttempts, $this->lockoutMinutes);
    }

    /**
     * Get remaining lockout time in seconds.
     */
    public function getRemainingLockoutTime(string $email): int
    {
        $lastAttempt = LoginAttempt::forEmail($email)
            ->failed()
            ->orderBy('attempted_at', 'desc')
            ->first();

        if (!$lastAttempt) {
            return 0;
        }

        $lockoutEnds = $lastAttempt->attempted_at->addMinutes($this->lockoutMinutes);
        
        return max(0, now()->diffInSeconds($lockoutEnds, false));
    }
}
