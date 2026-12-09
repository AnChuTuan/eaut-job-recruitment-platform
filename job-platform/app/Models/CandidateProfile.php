<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class CandidateProfile extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'user_id',
        'avatar_url',
        'career_summary',
        'skills',
        'experience',
        'education',
        'completion_score',
        'is_searchable',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'is_searchable' => 'boolean',
        'completion_score' => 'integer',
    ];

    /**
     * User relationship.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * CVs belonging to the candidate profile.
     */
    public function cvs(): HasMany
    {
        return $this->hasMany(Cv::class, 'candidate_profile_id')->latest();
    }

    /**
     * The default CV for the candidate profile.
     */
    public function defaultCv(): HasOne
    {
        return $this->hasOne(Cv::class, 'candidate_profile_id')->where('is_default', true);
    }

    /**
     * Get the public avatar URL only if the file exists on the public disk, with cache busting.
     */
    public function getAvatarFullUrlAttribute(): ?string
    {
        $url = $this->avatar_url;
        if (empty($url)) {
            return null;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        $clean = ltrim((string) preg_replace('#^/?storage/#', '', $url), '/');
        if ($clean === '' || ! Storage::disk('public')->exists($clean)) {
            return null;
        }

        $assetUrl = asset('storage/'.$clean);
        $version = $this->updated_at?->timestamp;

        return $version ? "{$assetUrl}?v={$version}" : $assetUrl;
    }

    /**
     * Calculate and store the profile completion percentage.
     * Returns the completion score (0-100).
     */
    public function recalculateCompletionScore(?bool $hasCvs = null): int
    {
        $score = 0;
        $user = $this->user;

        // Basic info (name, email, phone) - up to 15%
        if ($user && ! empty($user->name) && ! empty($user->email) && ! empty($user->phone)) {
            $score += 15;
        } elseif ($user && (! empty($user->name) || ! empty($user->phone))) {
            $score += 8;
        }

        // Avatar - 15%
        if (! empty($this->avatar_url)) {
            $score += 15;
        }

        // Career summary - 15%
        if (! empty(trim((string) ($this->career_summary ?? '')))) {
            $score += 15;
        }

        // Skills - 15%
        if (! empty(trim((string) ($this->skills ?? '')))) {
            $score += 15;
        }

        // Experience - 15%
        if (! empty(trim((string) ($this->experience ?? '')))) {
            $score += 15;
        }

        // Education - 10%
        if (! empty(trim((string) ($this->education ?? '')))) {
            $score += 10;
        }

        // At least one CV uploaded - 15%
        $hasAnyCv = $hasCvs ?? $this->cvs()->exists();
        if ($hasAnyCv) {
            $score += 15;
        }

        $this->completion_score = min(100, $score);
        if ($this->isDirty('completion_score') || ! $this->exists) {
            $this->save();
        }

        return $this->completion_score;
    }
}
