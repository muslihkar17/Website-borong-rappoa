<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'login_attempts',
        'last_attempt_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
            'last_attempt_at' => 'datetime',
        ];
    }

    /**
     * Check if account is locked
     */
    public function isLocked(): bool
    {
        if ($this->last_attempt_at && $this->last_attempt_at->isFuture()) {
            return true;
        }

        if ($this->last_attempt_at && $this->last_attempt_at->isPast()) {
            $this->last_attempt_at = null;
            $this->login_attempts = 0;
            $this->save();
        }

        return false;
    }

    /**
     * Increment login attempts
     */
    public function incrementLoginAttempts(): void
    {
        $this->increment('login_attempts');

        // Lock account after 5 failed attempts for 30 minutes
        if ($this->login_attempts >= 5) {
            $this->last_attempt_at = now()->addMinutes(30);
            $this->save();
        }
    }

    /**
     * Reset login attempts
     */
    public function resetLoginAttempts(): void
    {
        $this->login_attempts = 0;
        $this->last_attempt_at = null;
        $this->save();
    }
}
