<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsRequest;
use App\Http\Requests\UpdateNewsRequest;
use App\Models\News;
use App\Services\NewsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function __construct(
        protected NewsService $newsService,
    ) {}

    public function index(): View
    {
        $news = $this->newsService->getPaginated(
            request('search'),
            request('category'),
            request('status'),
            request('author_id') ? (int) request('author_id') : null,
            request('published_from'),
            request('published_to'),
            request('sort', 'desc'),
        );

        $stats = $this->newsService->getStats();
        $categories = $this->newsService->getCategories();
        $authors = $this->newsService->getAuthors();

        return view('news.index', compact('news', 'stats', 'categories', 'authors'));
    }

    public function create(): View
    {
        $categories = $this->newsService->getCategories();

        return view('news.create', compact('categories'));
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $this->newsService->create($request->validated(), auth()->id());

        return redirect()->route('news.index')
            ->with('success', 'News article created successfully.');
    }

    public function show(News $news): View
    {
        $news->load('author');

        return view('news.show', compact('news'));
    }

    public function edit(News $news): View
    {
        $news->load('author');
        $categories = $this->newsService->getCategories();

        return view('news.edit', compact('news', 'categories'));
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $this->newsService->update($news, $request->validated());

        return redirect()->route('news.index')
            ->with('success', 'News article updated successfully.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->newsService->delete($news);

        return redirect()->route('news.index')
            ->with('success', 'News article deleted successfully.');
    }

    public function publish(News $news): RedirectResponse
    {
        $this->newsService->publish($news);

        return redirect()->route('news.index')
            ->with('success', 'News article published successfully.');
    }

    public function unpublish(News $news): RedirectResponse
    {
        $this->newsService->unpublish($news);

        return redirect()->route('news.index')
            ->with('success', 'News article unpublished successfully.');
    }

    public function archive(News $news): RedirectResponse
    {
        $this->newsService->archive($news);

        return redirect()->route('news.index')
            ->with('success', 'News article archived successfully.');
    }
}
