<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class LoginAttempt extends Model
{
    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'ip_address',
        'successful',
        'attempted_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'successful' => 'boolean',
            'attempted_at' => 'datetime',
        ];
    }

    /**
     * Scope a query to only include attempts for a specific email.
     */
    public function scopeForEmail(Builder $query, string $email): Builder
    {
        return $query->where('email', $email);
    }

    /**
     * Scope a query to only include recent attempts (within minutes).
     */
    public function scopeRecent(Builder $query, int $minutes = 15): Builder
    {
        return $query->where('attempted_at', '>=', now()->subMinutes($minutes));
    }

    /**
     * Scope a query to only include failed attempts.
     */
    public function scopeFailed(Builder $query): Builder
    {
        return $query->where('successful', false);
    }

    /**
     * Get the count of recent failed attempts for an email.
     */
    public static function recentFailedCount(string $email, int $minutes = 15): int
    {
        return static::forEmail($email)
            ->recent($minutes)
            ->failed()
            ->count();
    }

    /**
     * Check if an email is locked out due to too many failed attempts.
     */
    public static function isLockedOut(string $email, int $maxAttempts = 5, int $minutes = 15): bool
    {
        return static::recentFailedCount($email, $minutes) >= $maxAttempts;
    }

    /**
     * Record a login attempt.
     */
    public static function record(string $email, string $ipAddress, bool $successful): static
    {
        return static::create([
            'email' => $email,
            'ip_address' => $ipAddress,
            'successful' => $successful,
            'attempted_at' => now(),
        ]);
    }
}
