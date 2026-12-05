<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\Application;
use App\Models\Notification as UserNotification;
use App\Models\AuditLog;

#[Fillable(['name', 'email', 'phone', 'password', 'role', 'account_status', 'email_verified_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'account_status',
        'email_verified_at',
    ];

    /**
     * Hidden attributes.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relationships
    public function candidateProfile(): HasOne
    {
        return $this->hasOne(CandidateProfile::class, 'user_id');
    }

    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'user_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'candidate_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(UserNotification::class, 'user_id')->latest();
    }

    public function unreadNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class, 'user_id')
                    ->where('is_read', false)
                    ->latest();
    }

    public function auditLogsReceived(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'target_id')
                    ->where('target_type', 'User')
                    ->latest('id');
    }

    public function auditLogsPerformed(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'admin_id')
                    ->latest('id');
    }

    // Role helper methods
    public function isCandidate(): bool
    {
        return $this->role === 'candidate';
    }

    public function isEmployer(): bool
    {
        return $this->role === 'employer';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Account status helpers
    public function isActive(): bool
    {
        return $this->account_status === 'active';
    }

    public function isSuspended(): bool
    {
        return $this->account_status === 'suspended';
    }

    public function isBanned(): bool
    {
        return $this->account_status === 'banned';
    }
}
