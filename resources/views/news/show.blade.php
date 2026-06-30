<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('News Detail') }}
            </h2>
            <div class="flex items-center gap-2">
                @can('edit news')
                    <a href="{{ route('news.edit', $news) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500 focus:bg-yellow-500 active:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        {{ __('Edit') }}
                    </a>
                @endcan
                <a href="{{ route('news.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Back') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $news->category_badge }}">
                            {{ $news->category_label }}
                        </span>
                        <span class="px-2 ml-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $news->status_badge }}">
                            {{ $news->status_label }}
                        </span>
                    </div>

                    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $news->title }}</h1>

                    <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400 mb-6">
                        <span>By <span class="font-medium text-gray-700 dark:text-gray-300">{{ $news->author?->name ?? 'Unknown' }}</span></span>
                        <span>|</span>
                        <span>Created: {{ $news->created_at->format('M d, Y') }}</span>
                        @if($news->published_at)
                            <span>|</span>
                            <span>Published: {{ $news->published_at->format('M d, Y') }}</span>
                        @endif
                    </div>

                    @if($news->featured_image)
                        <div class="mb-6">
                            <img src="{{ $news->featured_image_url }}" alt="{{ $news->title }}" class="w-full h-64 object-cover rounded-lg">
                        </div>
                    @endif

                    @if($news->excerpt)
                        <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <p class="text-gray-700 dark:text-gray-300 italic">{{ $news->excerpt }}</p>
                        </div>
                    @endif

                    <div class="prose dark:prose-invert max-w-none text-gray-900 dark:text-gray-100">
                        {!! $news->content !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
