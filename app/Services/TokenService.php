<?php

namespace App\Services;

use App\Models\EmailVerificationToken;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TokenService
{
    /**
     * Email verification token expiry in hours.
     */
    protected int $verificationTokenExpiry = 24;

    /**
     * Password reset token expiry in minutes.
     */
    protected int $resetTokenExpiry = 60;

    /**
     * Generate a verification token for a user.
     */
    public function generateVerificationToken(User $user): string
    {
        // Delete any existing tokens for this user
        EmailVerificationToken::where('user_id', $user->id)->delete();

        // Generate cryptographically secure token
        $token = $this->generateSecureToken();

        EmailVerificationToken::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $token),
            'expires_at' => now()->addHours($this->verificationTokenExpiry),
            'created_at' => now(),
        ]);

        return $token;
    }

    /**
     * Generate a password reset token for a user.
     */
    public function generatePasswordResetToken(User $user): string
    {
        // Delete any existing tokens for this email
        DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->delete();

        // Generate cryptographically secure token
        $token = $this->generateSecureToken();

        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => hash('sha256', $token),
            'created_at' => now(),
        ]);

        return $token;
    }

    /**
     * Validate a verification token.
     */
    public function validateVerificationToken(string $token): ?User
    {
        $hashedToken = hash('sha256', $token);

        $tokenRecord = EmailVerificationToken::where('token', $hashedToken)
            ->valid()
            ->first();

        if (!$tokenRecord) {
            return null;
        }

        return $tokenRecord->user;
    }

    /**
     * Validate a password reset token.
     */
    public function validatePasswordResetToken(string $token): ?User
    {
        $hashedToken = hash('sha256', $token);

        $tokenRecord = DB::table('password_reset_tokens')
            ->where('token', $hashedToken)
            ->where('created_at', '>=', now()->subMinutes($this->resetTokenExpiry))
            ->first();

        if (!$tokenRecord) {
            return null;
        }

        return User::where('email', $tokenRecord->email)->first();
    }

    /**
     * Invalidate a verification token.
     */
    public function invalidateVerificationToken(string $token): void
    {
        $hashedToken = hash('sha256', $token);
        EmailVerificationToken::where('token', $hashedToken)->delete();
    }

    /**
     * Invalidate a password reset token.
     */
    public function invalidatePasswordResetToken(string $token): void
    {
        $hashedToken = hash('sha256', $token);
        DB::table('password_reset_tokens')
            ->where('token', $hashedToken)
            ->delete();
    }

    /**
     * Invalidate all password reset tokens for an email.
     */
    public function invalidateAllPasswordResetTokens(string $email): void
    {
        DB::table('password_reset_tokens')
            ->where('email', $email)
            ->delete();
    }

    /**
     * Generate a cryptographically secure random token.
     */
    protected function generateSecureToken(): string
    {
        // Generate 32 bytes (256 bits) of random data
        return bin2hex(random_bytes(32));
    }

    /**
     * Check if a verification token exists and is valid.
     */
    public function isVerificationTokenValid(string $token): bool
    {
        return $this->validateVerificationToken($token) !== null;
    }

    /**
     * Check if a password reset token exists and is valid.
     */
    public function isPasswordResetTokenValid(string $token): bool
    {
        return $this->validatePasswordResetToken($token) !== null;
    }

    /**
     * Get token expiry information.
     */
    public function getVerificationTokenExpiry(): int
    {
        return $this->verificationTokenExpiry;
    }

    /**
     * Get password reset token expiry information.
     */
    public function getPasswordResetTokenExpiry(): int
    {
        return $this->resetTokenExpiry;
    }
}
