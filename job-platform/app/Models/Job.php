<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'company_id',
        'title',
        'category',
        'job_level',
        'employment_type',
        'quantity',
        'deadline',
        'salary_min',
        'salary_max',
        'currency',
        'location',
        'description',
        'requirements',
        'benefits',
        'skills',
        'status',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'deadline' => 'date',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'quantity' => 'integer',
    ];

    /**
     * The company that posted the job.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    /**
     * Applications submitted for this job.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'job_id');
    }

    /**
     * Scope a query to only approved jobs.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only active jobs (approved and not past deadline).
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'approved')
                     ->whereDate('deadline', '>=', now()->toDateString());
    }

    /**
     * Accessor for a human‑readable salary string.
     */
    public function getFormattedSalaryAttribute(): string
    {
        if (empty($this->salary_min) && empty($this->salary_max)) {
            return 'Thỏa thuận';
        }

        $formatNumber = function ($val) {
            if ($val >= 1000000) {
                $mil = $val / 1000000;
                return rtrim(rtrim(number_format($mil, 1, '.', ''), '0'), '.') . ' triệu';
            }
            return number_format($val, 0, ',', '.') . ' ' . $this->currency;
        };

        if ($this->salary_min && $this->salary_max) {
            return $formatNumber($this->salary_min) . ' - ' . $formatNumber($this->salary_max) . ' ' . $this->currency;
        }

        if ($this->salary_min) {
            return 'Từ ' . $formatNumber($this->salary_min) . ' ' . $this->currency;
        }

        // Only salary_max is set
        return 'Đến ' . $formatNumber($this->salary_max) . ' ' . $this->currency;
    }
}
