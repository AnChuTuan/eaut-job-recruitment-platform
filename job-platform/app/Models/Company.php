<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Company extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'company_name',
        'logo_url',
        'tax_code',
        'address',
        'email',
        'phone',
        'website',
        'industry',
        'company_size',
        'description',
        'verification_status',
    ];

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
        // Remove only a leading 'storage/' prefix and leading slash, then generate asset URL.
        $clean = ltrim((string) preg_replace('#^/?storage/#', '', $url), '/');

        return Storage::disk('public')->url($clean);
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
