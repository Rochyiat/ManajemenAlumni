<?php

namespace App\Models;

use App\Enums\AchievementLevel;
use App\Enums\AchievementStatus;
use App\Enums\AchievementType;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Achievement extends Model
{
    use HasFactory, Auditable;
    use HasFactory;

    protected $fillable = [
        'alumni_id',
        'title',
        'slug',
        'description',
        'achievement_type',
        'achievement_level',
        'organization',
        'achievement_date',
        'year',
        'photo',
        'status',
        'review_notes',
        'is_published',
        'is_featured',
        'published_at',
        'created_by',
        'reviewed_at',
        'reviewed_by',
        'published_by',
        'evidence_file',
    ];

    protected $casts = [
        'achievement_type' => AchievementType::class,
        'achievement_level' => AchievementLevel::class,
        'status' => AchievementStatus::class,
        'achievement_date' => 'date',
        'year' => 'integer',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    // --- Relationships ---

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    // --- Scopes ---

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', AchievementStatus::Approved)
            ->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', AchievementStatus::Draft);
    }

    public function scopeSubmitted(Builder $query): Builder
    {
        return $query->where('status', AchievementStatus::Submitted);
    }

    public function scopeUnderReview(Builder $query): Builder
    {
        return $query->where('status', AchievementStatus::UnderReview);
    }

    public function scopeNeedsRevision(Builder $query): Builder
    {
        return $query->where('status', AchievementStatus::NeedsRevision);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', AchievementStatus::Approved);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', AchievementStatus::Rejected);
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', AchievementStatus::Archived);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeLatest(Builder $query): Builder
    {
        return $query->latest('achievement_date');
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('organization', 'like', "%{$search}%")
                ->orWhereHas('alumni', function ($aq) use ($search) {
                    $aq->where('full_name', 'like', "%{$search}%");
                });
        });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['achievement_type'])) {
            $query->where('achievement_type', $filters['achievement_type']);
        }

        if (! empty($filters['achievement_level'])) {
            $query->where('achievement_level', $filters['achievement_level']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['is_featured']) && $filters['is_featured'] !== '') {
            $query->where('is_featured', filter_var($filters['is_featured'], FILTER_VALIDATE_BOOLEAN));
        }

        if (! empty($filters['year'])) {
            $query->where('year', $filters['year']);
        }

        return $query;
    }

    // --- Accessors ---

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        return \Storage::disk('public')->url($this->photo);
    }

    public function getEvidenceFileUrlAttribute(): ?string
    {
        if (! $this->evidence_file) {
            return null;
        }

        return \Storage::disk('public')->url($this->evidence_file);
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->achievement_type->label();
    }

    public function getLevelLabelAttribute(): string
    {
        return $this->achievement_level->label();
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status->label();
    }

    public function getTypeBadgeAttribute(): string
    {
        return $this->achievement_type->badgeColor();
    }

    public function getLevelBadgeAttribute(): string
    {
        return $this->achievement_level->badgeColor();
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status->badgeColor();
    }

    // --- Helpers ---

    public static function generateSlug(string $title): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public function isEditable(): bool
    {
        return $this->status->isEditable();
    }

    public function isSubmittable(): bool
    {
        return $this->status->isSubmittable();
    }

    public function isReviewable(): bool
    {
        return $this->status->isReviewable();
    }

    public function isPublished(): bool
    {
        return $this->status === AchievementStatus::Approved && $this->is_published;
    }
}
