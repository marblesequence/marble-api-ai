<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'department', 'firebase_uid', 'avatar_url'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'administrator';
    public const ROLE_ML_ENGINEER = 'ml_engineer';
    public const ROLE_DEVELOPER = 'developer';
    public const ROLE_VIEWER = 'viewer';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function canManageModels(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_ML_ENGINEER], true);
    }

    public function canManageEndpoints(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_ML_ENGINEER], true);
    }

    public function canManageConfigs(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_ML_ENGINEER], true);
    }

    public function canManageKeys(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_DEVELOPER], true);
    }

    public function canDeleteKey(ApiKey $key): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->role === self::ROLE_DEVELOPER && $key->user_id === $this->id;
    }

    public function canLogRequests(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_ML_ENGINEER, self::ROLE_DEVELOPER], true);
    }

    public function canDeleteRecords(): bool
    {
        return $this->isAdmin();
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Administrator',
            self::ROLE_ML_ENGINEER => 'ML Engineer',
            self::ROLE_DEVELOPER => 'Developer',
            default => 'Viewer',
        };
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : 'MS';
    }

    public function apiKeys(): HasMany
    {
        return $this->hasMany(ApiKey::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
