<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('News Detail') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('public-news.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 text-sm">
                                News
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                                <span class="ml-1 text-sm text-gray-500 dark:text-gray-400">{{ Str::limit($news->title, 40) }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>

            <article class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $news->category_badge }}">
                            {{ $news->category_label }}
                        </span>
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $news->title }}</h1>

                    <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400 mb-6">
                        <span>By <span class="font-medium text-gray-700 dark:text-gray-300">{{ $news->author?->name ?? 'Unknown' }}</span></span>
                        <span>|</span>
                        <span>{{ $news->published_at?->format('F d, Y') ?? '' }}</span>
                    </div>

                    @if($news->featured_image)
                        <div class="mb-6">
                            <img src="{{ $news->featured_image_url }}" alt="{{ $news->title }}" class="w-full h-64 sm:h-96 object-cover rounded-lg">
                        </div>
                    @endif

                    @if($news->excerpt)
                        <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border-l-4 border-indigo-500">
                            <p class="text-gray-700 dark:text-gray-300 italic">{{ $news->excerpt }}</p>
                        </div>
                    @endif

                    <div class="prose dark:prose-invert max-w-none text-gray-900 dark:text-gray-100">
                        {!! $news->content !!}
                    </div>
                </div>
            </article>

            @if($relatedNews->isNotEmpty())
                <div class="mt-8">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">Related News</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($relatedNews as $related)
                            <a href="{{ route('public-news.show', $related->slug) }}" class="block">
                                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow duration-200 h-full">
                                    <div class="flex h-full">
                                        <div class="w-32 h-32 bg-gray-200 dark:bg-gray-700 flex-shrink-0 overflow-hidden">
                                            @if($related->featured_image)
                                                <img src="{{ $related->featured_image_url }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="p-4 flex flex-col justify-center">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $related->category_badge }} w-fit mb-1">
                                                {{ $related->category_label }}
                                            </span>
                                            <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100 line-clamp-2">{{ $related->title }}</h3>
                                            <span class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $related->published_at?->format('M d, Y') ?? '' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
