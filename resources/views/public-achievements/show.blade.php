<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Achievement Detail') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('public-achievements.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 text-sm">
                                Achievements
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                                <span class="ml-1 text-sm text-gray-500 dark:text-gray-400">{{ Str::limit($achievement->title, 40) }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>

            <article class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $achievement->type_badge }}">
                            {{ $achievement->type_label }}
                        </span>
                        <span class="px-2 ml-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $achievement->level_badge }}">
                            {{ $achievement->level_label }}
                        </span>
                        @if($achievement->is_featured)
                            <span class="px-2 ml-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                Featured
                            </span>
                        @endif
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $achievement->title }}</h1>

                    <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400 mb-6">
                        <span>By <span class="font-medium text-gray-700 dark:text-gray-300">{{ $achievement->alumni?->full_name ?? 'Unknown' }}</span></span>
                        <span>|</span>
                        @if($achievement->alumni?->department)
                            <span>{{ $achievement->alumni->department->name }}</span>
                            <span>|</span>
                        @endif
                        @if($achievement->alumni?->graduationYear)
                            <span>Class of {{ $achievement->alumni->graduationYear->year }}</span>
                            <span>|</span>
                        @endif
                        <span>{{ $achievement->achievement_date?->format('F d, Y') ?? $achievement->year ?? '' }}</span>
                    </div>

                    @if($achievement->photo)
                        <div class="mb-6">
                            <img src="{{ $achievement->photo_url }}" alt="{{ $achievement->title }}" class="w-full h-64 sm:h-96 object-cover rounded-lg">
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        @if($achievement->organization)
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Organization</p>
                                <p class="text-lg text-gray-900 dark:text-gray-100">{{ $achievement->organization }}</p>
                            </div>
                        @endif
                        @if($achievement->achievement_date)
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Achievement Date</p>
                                <p class="text-lg text-gray-900 dark:text-gray-100">{{ $achievement->achievement_date->format('F d, Y') }}</p>
                            </div>
                        @endif
                    </div>

                    @if($achievement->description)
                        <div class="prose dark:prose-invert max-w-none text-gray-900 dark:text-gray-100">
                            {!! nl2br(e($achievement->description)) !!}
                        </div>
                    @endif
                </div>
            </article>

            @if($relatedAchievements->isNotEmpty())
                <div class="mt-8">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">Related Achievements</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($relatedAchievements as $related)
                            <a href="{{ route('public-achievements.show', $related->slug) }}" class="block">
                                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow duration-200 h-full">
                                    <div class="flex h-full">
                                        <div class="w-32 h-32 bg-gray-200 dark:bg-gray-700 flex-shrink-0 overflow-hidden">
                                            @if($related->photo)
                                                <img src="{{ $related->photo_url }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="p-4 flex flex-col justify-center">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $related->type_badge }} w-fit mb-1">
                                                {{ $related->type_label }}
                                            </span>
                                            <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100 line-clamp-2">{{ $related->title }}</h3>
                                            <span class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $related->alumni?->full_name ?? 'Unknown' }}</span>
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
