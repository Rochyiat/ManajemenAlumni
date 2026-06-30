<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Achievement Detail') }}
            </h2>
            <div class="flex items-center gap-2">
                @can('edit achievements')
                    <a href="{{ route('achievements.edit', $achievement) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500 focus:bg-yellow-500 active:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        {{ __('Edit') }}
                    </a>
                @endcan
                <a href="{{ route('achievements.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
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
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $achievement->type_badge }}">
                            {{ $achievement->type_label }}
                        </span>
                        <span class="px-2 ml-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $achievement->level_badge }}">
                            {{ $achievement->level_label }}
                        </span>
                        <span class="px-2 ml-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $achievement->status_badge }}">
                            {{ $achievement->status_label }}
                        </span>
                        @if($achievement->is_featured)
                            <span class="px-2 ml-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                Featured
                            </span>
                        @endif
                        @if($achievement->is_published)
                            <span class="px-2 ml-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Published
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $achievement->title }}</h1>

                    <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400 mb-6">
                        <span>Alumni: <span class="font-medium text-gray-700 dark:text-gray-300">{{ $achievement->alumni?->full_name ?? 'Unknown' }}</span></span>
                        <span>|</span>
                        <span>Created by: <span class="font-medium text-gray-700 dark:text-gray-300">{{ $achievement->creator?->name ?? 'Unknown' }}</span></span>
                        <span>|</span>
                        <span>Created: {{ $achievement->created_at->format('M d, Y') }}</span>
                    </div>

                    @if($achievement->review_notes)
                        <div class="mb-4 p-4 bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-md">
                            <h4 class="text-sm font-medium text-orange-800 dark:text-orange-200 mb-1">Review Notes</h4>
                            <p class="text-sm text-orange-700 dark:text-orange-300">{{ $achievement->review_notes }}</p>
                        </div>
                    @endif

                    @if($achievement->photo)
                        <div class="mb-6">
                            <img src="{{ $achievement->photo_url }}" alt="{{ $achievement->title }}" class="w-full h-64 object-cover rounded-lg">
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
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
                        @if($achievement->year)
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Year</p>
                                <p class="text-lg text-gray-900 dark:text-gray-100">{{ $achievement->year }}</p>
                            </div>
                        @endif
                        @if($achievement->alumni?->department)
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Department</p>
                                <p class="text-lg text-gray-900 dark:text-gray-100">{{ $achievement->alumni->department->name }}</p>
                            </div>
                        @endif
                        @if($achievement->alumni?->graduationYear)
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Graduation Year</p>
                                <p class="text-lg text-gray-900 dark:text-gray-100">{{ $achievement->alumni->graduationYear->year }}</p>
                            </div>
                        @endif
                    </div>

                    @if($achievement->evidence_file)
                        <div class="mb-6">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Evidence File</p>
                            <a href="{{ $achievement->evidence_file_url }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                View Evidence File
                            </a>
                        </div>
                    @endif

                    @if($achievement->description)
                        <div class="prose dark:prose-invert max-w-none text-gray-900 dark:text-gray-100">
                            {!! nl2br(e($achievement->description)) !!}
                        </div>
                    @endif

                    @if($achievement->reviewer)
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Reviewed By</p>
                                    <p class="text-sm text-gray-900 dark:text-gray-100">{{ $achievement->reviewer->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Reviewed At</p>
                                    <p class="text-sm text-gray-900 dark:text-gray-100">{{ $achievement->reviewed_at?->format('M d, Y H:i') ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($achievement->publisher)
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Published By</p>
                                    <p class="text-sm text-gray-900 dark:text-gray-100">{{ $achievement->publisher->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Published At</p>
                                    <p class="text-sm text-gray-900 dark:text-gray-100">{{ $achievement->published_at?->format('M d, Y H:i') ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
