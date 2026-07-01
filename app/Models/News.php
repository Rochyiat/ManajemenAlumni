<?php

namespace App\Models;

use App\Enums\NewsCategory;
use App\Enums\NewsStatus;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'featured_image',
        'author_id',
        'status',
        'published_at',
    ];

    protected $casts = [
        'category' => NewsCategory::class,
        'status' => NewsStatus::class,
        'published_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // --- Scopes ---

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', NewsStatus::Published)
            ->where(function ($q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', NewsStatus::Draft);
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', NewsStatus::Archived);
    }

    public function scopeLatestPublished(Builder $query, int $limit = 5): Builder
    {
        return $query->published()
            ->latest('published_at')
            ->limit($limit);
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('content', 'like', "%{$search}%")
                ->orWhere('excerpt', 'like', "%{$search}%");
        });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['author_id'])) {
            $query->where('author_id', $filters['author_id']);
        }

        if (! empty($filters['published_from'])) {
            $query->where('published_at', '>=', $filters['published_from']);
        }

        if (! empty($filters['published_to'])) {
            $query->where('published_at', '<=', $filters['published_to']);
        }

        return $query;
    }

    // --- Accessors ---

    public function getFeaturedImageUrlAttribute(): ?string
    {
        if (! $this->featured_image) {
            return null;
        }

        return \Storage::disk('public')->url($this->featured_image);
    }

    public function getCategoryLabelAttribute(): string
    {
        return $this->category->label();
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status->label();
    }

    public function getCategoryBadgeAttribute(): string
    {
        return $this->category->badgeColor();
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
}
