<?php

namespace App\Services;

use App\Enums\NewsCategory;
use App\Enums\NewsStatus;
use App\Models\News;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class NewsService
{
    public function getPaginated(
        ?string $search = null,
        ?string $category = null,
        ?string $status = null,
        ?int $authorId = null,
        ?string $publishedFrom = null,
        ?string $publishedTo = null,
        string $sort = 'desc',
        int $perPage = 12,
    ): LengthAwarePaginator {
        $query = News::with('author');

        $query->search($search);

        $query->filter(array_filter([
            'category' => $category,
            'status' => $status,
            'author_id' => $authorId,
            'published_from' => $publishedFrom,
            'published_to' => $publishedTo,
        ]));

        $query->orderBy('created_at', $sort === 'asc' ? 'asc' : 'desc');

        return $query->paginate($perPage)->withQueryString();
    }

    public function getPublicPaginated(
        ?string $search = null,
        ?string $category = null,
        string $sort = 'desc',
        int $perPage = 12,
    ): LengthAwarePaginator {
        $query = News::published()->with('author');

        $query->search($search);

        if ($category) {
            $query->where('category', $category);
        }

        $query->latest('published_at');

        return $query->paginate($perPage)->withQueryString();
    }

    public function create(array $data, ?int $authorId): News
    {
        $data['slug'] = News::generateSlug($data['title']);
        $data['author_id'] = $authorId;

        if (! isset($data['status'])) {
            $data['status'] = NewsStatus::Draft;
        }

        if (isset($data['featured_image']) && $data['featured_image'] instanceof UploadedFile) {
            $data['featured_image'] = $data['featured_image']->store('news', 'public');
        }

        if (
            ($data['status'] === NewsStatus::Published || $data['status'] === 'published')
            && empty($data['published_at'])
        ) {
            $data['published_at'] = now();
        }

        return News::create($data);
    }

    public function update(News $news, array $data): News
    {
        if (isset($data['title']) && $data['title'] !== $news->title) {
            $data['slug'] = News::generateSlug($data['title']);
        }

        $oldStatus = $news->status;

        if (isset($data['featured_image']) && $data['featured_image'] instanceof UploadedFile) {
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
            }
            $data['featured_image'] = $data['featured_image']->store('news', 'public');
        }

        $newStatus = $data['status'] ?? $news->status;
        if (
            ($newStatus === NewsStatus::Published || $newStatus === 'published')
            && ($oldStatus === NewsStatus::Draft || $oldStatus === NewsStatus::Archived || $oldStatus === 'draft' || $oldStatus === 'archived')
            && empty($data['published_at'])
        ) {
            $data['published_at'] = $news->published_at ?? now();
        }

        $news->update($data);

        return $news;
    }

    public function delete(News $news): bool
    {
        if ($news->featured_image) {
            Storage::disk('public')->delete($news->featured_image);
        }

        return $news->delete();
    }

    public function publish(News $news): News
    {
        $news->update([
            'status' => NewsStatus::Published,
            'published_at' => $news->published_at ?? now(),
        ]);

        return $news;
    }

    public function unpublish(News $news): News
    {
        $news->update([
            'status' => NewsStatus::Draft,
        ]);

        return $news;
    }

    public function archive(News $news): News
    {
        $news->update([
            'status' => NewsStatus::Archived,
        ]);

        return $news;
    }

    public function getStats(): array
    {
        return [
            'total' => News::count(),
            'draft' => News::draft()->count(),
            'published' => News::published()->count(),
            'archived' => News::archived()->count(),
        ];
    }

    public function getCategories(): Collection
    {
        return collect(NewsCategory::cases())->map(fn ($c) => [
            'value' => $c->value,
            'label' => $c->label(),
        ]);
    }

    public function getAuthors(): Collection
    {
        return User::whereHas('news', function ($q) {
            $q->select('author_id');
        })->distinct()->get(['id', 'name']);
    }

    public function getLatestPublished(int $limit = 5): Collection
    {
        return News::latestPublished($limit)->with('author')->get();
    }

    public function getRelatedNews(News $news, int $limit = 4): Collection
    {
        return News::published()
            ->where('category', $news->category)
            ->where('id', '!=', $news->id)
            ->latest('published_at')
            ->limit($limit)
            ->with('author')
            ->get();
    }
}
