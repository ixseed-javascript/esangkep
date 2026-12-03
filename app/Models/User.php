<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_KRAMA = 'krama';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'is_active',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isKrama(): bool
    {
        return $this->role === self::ROLE_KRAMA;
    }

    public function roleLabel(): string
    {
        return $this->isAdmin() ? 'Pengurus Banjar' : 'Krama Banjar';
    }

    public function aspirations(): HasMany
    {
        return $this->hasMany(Aspiration::class);
    }

    public function reviewedAspirations(): HasMany
    {
        return $this->hasMany(Aspiration::class, 'reviewed_by');
    }

    public function createdMeetings(): HasMany
    {
        return $this->hasMany(Meeting::class, 'created_by');
    }

    public function createdDecisions(): HasMany
    {
        return $this->hasMany(Decision::class, 'created_by');
    }

    public function assignedActionItems(): HasMany
    {
        return $this->hasMany(ActionItem::class, 'assigned_to');
    }

    public function progressUpdates(): HasMany
    {
        return $this->hasMany(ProgressUpdate::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
