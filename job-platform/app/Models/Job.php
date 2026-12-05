<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Công nghệ thông tin',
        'Kinh doanh & Bán hàng',
        'Logistics & Vận chuyển',
        'Marketing & Truyền thông',
        'Phân tích dữ liệu',
        'Tài chính - Kế toán',
        'Thiết kế đồ họa / UI-UX',
    ];

    public const LOCATIONS = [
        'Hà Nội',
        'TP. Hồ Chí Minh',
        'Đà Nẵng',
        'Toàn quốc',
        'Remote',
    ];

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

    public function getIsUrgentAttribute(): bool
    {
        return $this->deadline !== null
            && $this->deadline->greaterThanOrEqualTo(today())
            && $this->deadline->lessThanOrEqualTo(today()->addDays(3));
    }

    /**
     * Accessor for a human‑readable salary string.
     */
    public function getFormattedSalaryAttribute(): string
    {
        $min = $this->salary_min !== null && (float) $this->salary_min > 0 ? (float) $this->salary_min : null;
        $max = $this->salary_max !== null && (float) $this->salary_max > 0 ? (float) $this->salary_max : null;

        if ($min === null && $max === null) {
            return 'Thỏa thuận';
        }

        $currency = $this->currency ?: 'VND';

        $formatNumber = function (float $val) use ($currency): string {
            if ($currency === 'VND' && $val >= 1000000) {
                $mil = $val / 1000000;

                return rtrim(rtrim(number_format($mil, 1, '.', ''), '0'), '.') . ' triệu';
            }

            return number_format($val, 0, ',', '.');
        };

        if ($min !== null && $max !== null) {
            return $formatNumber($min) . ' - ' . $formatNumber($max) . ' ' . $currency;
        }

        if ($min !== null) {
            return 'Từ ' . $formatNumber($min) . ' ' . $currency;
        }

        // Only salary_max is set
        return 'Đến ' . $formatNumber($max) . ' ' . $currency;
    }
}
