<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Services\NewsService;
use Illuminate\View\View;

class PublicNewsController extends Controller
{
    public function __construct(
        protected NewsService $newsService,
    ) {}

    public function index(): View
    {
        $news = $this->newsService->getPublicPaginated(
            request('search'),
            request('category'),
            request('sort', 'desc'),
        );

        $categories = $this->newsService->getCategories();

        return view('public-news.index', compact('news', 'categories'));
    }

    public function show(News $news): View
    {
        if ($news->status->value !== 'published') {
            abort(404);
        }

        $news->load('author');

        $relatedNews = $this->newsService->getRelatedNews($news, 4);

        return view('public-news.show', compact('news', 'relatedNews'));
    }
}
