<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    /**
     * Get full URL for the company logo, handling storage prefixes and absolute URLs.
     */
    public function getLogoFullUrlAttribute(): string
    {
        $url = $this->logo_url;
        if (empty($url)) {
            return '';
        }
        // Absolute URL?
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }
        // Remove any leading 'storage/' and leading slash, then generate asset URL.
        $clean = ltrim(str_replace('storage/', '', $url), '/');
        return asset('storage/' . $clean);
    }


    /**
     * The user that owns the company.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * All jobs posted by the company.
     */
    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class, 'company_id');
    }

    /**
     * Active (approved and not past deadline) jobs.
     */
    public function activeJobs(): HasMany
    {
        return $this->hasMany(Job::class, 'company_id')
                    ->where('status', 'approved')
                    ->whereDate('deadline', '>=', now()->toDateString());
    }

    /**
     * Company verification records.
     */
    public function verifications(): HasMany
    {
        return $this->hasMany(CompanyVerification::class);
    }
}
