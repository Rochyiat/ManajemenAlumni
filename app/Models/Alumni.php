<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alumni extends Model
{
    use HasFactory, Auditable;

    protected $table = 'alumnis';

    protected $fillable = [
        'user_id',
        'department_id',
        'graduation_year_id',
        'class_id',
        'nis',
        'nisn',
        'full_name',
        'gender',
        'birth_place',
        'birth_date',
        'email',
        'phone',
        'address',
        'profile_photo',
        'education_level',
        'current_university',
        'major',
        'employment_status',
        'company_name',
        'job_position',
        'salary',
        'linkedin',
        'instagram',
        'bio',
        'total_legalisir',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'salary' => 'decimal:2',
        'total_legalisir' => 'integer',
    ];

    protected $appends = ['profile_photo_url'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function graduationYear(): BelongsTo
    {
        return $this->belongsTo(GraduationYear::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(AlumniDocument::class);
    }

    public function tracerStudies(): HasMany
    {
        return $this->hasMany(TracerStudy::class);
    }

    public function legalizationRequests(): HasMany
    {
        return $this->hasMany(LegalizationRequest::class);
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if ($this->profile_photo) {
            return asset('storage/'.$this->profile_photo);
        }

        return null;
    }

    public function getHasProfilePhotoAttribute(): bool
    {
        return $this->profile_photo !== null;
    }
}
