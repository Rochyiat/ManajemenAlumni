<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Job extends Model
{
    use HasFactory, Auditable;

    protected $table = 'job_vacancies';

    protected $fillable = [
        'created_by',
        'title',
        'company_name',
        'company_logo',
        'industry',
        'employment_type',
        'work_mode',
        'location',
        'salary_min',
        'salary_max',
        'experience_level',
        'education_requirement',
        'description',
        'requirements',
        'benefits',
        'application_url',
        'contact_email',
        'contact_phone',
        'deadline',
        'status',
        'published_at',
    ];

    protected $casts = [
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'deadline' => 'date',
        'published_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // --- Scopes ---

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('status', 'closed');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(function (Builder $q) {
                $q->whereNull('deadline')->orWhere('deadline', '>=', now()->toDateString());
            });
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where('deadline', '<', now()->toDateString());
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('company_name', 'like', "%{$search}%")
                ->orWhere('industry', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%");
        });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['employment_type'])) {
            $query->where('employment_type', $filters['employment_type']);
        }

        if (! empty($filters['work_mode'])) {
            $query->where('work_mode', $filters['work_mode']);
        }

        if (! empty($filters['industry'])) {
            $query->where('industry', $filters['industry']);
        }

        if (! empty($filters['company_name'])) {
            $query->where('company_name', 'like', "%{$filters['company_name']}%");
        }

        if (! empty($filters['deadline_from'])) {
            $query->where('deadline', '>=', $filters['deadline_from']);
        }

        if (! empty($filters['deadline_to'])) {
            $query->where('deadline', '<=', $filters['deadline_to']);
        }

        return $query;
    }

    // --- Accessors ---

    public function getIsExpiredAttribute(): bool
    {
        return $this->status === 'published'
            && $this->deadline !== null
            && $this->deadline->isPast();
    }

    public function getSalaryRangeDisplayAttribute(): ?string
    {
        if ($this->salary_min && $this->salary_max) {
            return 'Rp '.number_format($this->salary_min, 0, ',', '.').' - Rp '.number_format($this->salary_max, 0, ',', '.');
        }

        if ($this->salary_min) {
            return 'From Rp '.number_format($this->salary_min, 0, ',', '.');
        }

        if ($this->salary_max) {
            return 'Up to Rp '.number_format($this->salary_max, 0, ',', '.');
        }

        return null;
    }

    public function getCompanyLogoUrlAttribute(): ?string
    {
        if ($this->company_logo) {
            return asset('storage/'.$this->company_logo);
        }

        return null;
    }

    public function getEmploymentTypeLabelAttribute(): string
    {
        return match ($this->employment_type) {
            'full_time' => 'Full Time',
            'part_time' => 'Part Time',
            'internship' => 'Internship',
            'contract' => 'Contract',
            'freelance' => 'Freelance',
            default => $this->employment_type,
        };
    }

    public function getWorkModeLabelAttribute(): string
    {
        return match ($this->work_mode) {
            'on_site' => 'On Site',
            'hybrid' => 'Hybrid',
            'remote' => 'Remote',
            default => $this->work_mode,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'published' => 'Published',
            'closed' => 'Closed',
            default => $this->status,
        };
    }
}
