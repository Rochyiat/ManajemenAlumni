<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TracerStudy extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'alumni_id',
        'status',
        'is_locked',
        'submitted_at',
        'college_name',
        'college_major',
        'college_degree',
        'college_address',
        'company_name',
        'job_position',
        'company_address',
        'employment_sector',
        'salary_range',
        'employment_duration',
        'is_job_related_to_major',
        'business_name',
        'business_type',
        'business_address',
        'business_sector',
        'business_revenue',
        'business_employees',
        'unemployed_reason',
        'unemployed_details',
        'is_looking_for_work',
        'notes',
    ];

    protected $casts = [
        'salary_range' => 'decimal:2',
        'business_revenue' => 'decimal:2',
        'business_employees' => 'integer',
        'is_locked' => 'boolean',
        'is_job_related_to_major' => 'boolean',
        'is_looking_for_work' => 'boolean',
        'submitted_at' => 'datetime',
    ];

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class);
    }

    public function scopeForAlumni($query, int $alumniId)
    {
        return $query->where('alumni_id', $alumniId);
    }

    public function scopeUnlocked($query)
    {
        return $query->where('is_locked', false);
    }

    public function scopeLocked($query)
    {
        return $query->where('is_locked', true);
    }

    public function isCollege(): bool
    {
        return $this->status === 'kuliah';
    }

    public function isEmployed(): bool
    {
        return $this->status === 'bekerja';
    }

    public function isEntrepreneur(): bool
    {
        return $this->status === 'wirausaha';
    }

    public function isUnemployed(): bool
    {
        return $this->status === 'belum_bekerja';
    }
}
