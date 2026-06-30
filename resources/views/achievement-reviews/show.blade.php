<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Review Achievement') }}
            </h2>
            <a href="{{ route('achievement-reviews.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Back to List') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded relative bg-green-100 border border-green-300 text-green-700" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 px-4 py-3 rounded relative bg-red-100 border border-red-300 text-red-700" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $achievement->title }}</h3>
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $achievement->status_badge }}">
                        {{ $achievement->status_label }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Alumni</label>
                        <p class="text-sm text-gray-900 dark:text-gray-100">{{ $achievement->alumni?->full_name ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Submitted By</label>
                        <p class="text-sm text-gray-900 dark:text-gray-100">{{ $achievement->creator?->name ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Type</label>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $achievement->type_badge }}">
                            {{ $achievement->type_label }}
                        </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Level</label>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $achievement->level_badge }}">
                            {{ $achievement->level_label }}
                        </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Organization</label>
                        <p class="text-sm text-gray-900 dark:text-gray-100">{{ $achievement->organization ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Date</label>
                        <p class="text-sm text-gray-900 dark:text-gray-100">{{ $achievement->achievement_date?->format('M d, Y') ?? $achievement->year ?? '-' }}</p>
                    </div>
                </div>

                @if($achievement->description)
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Description</label>
                        <p class="text-sm text-gray-900 dark:text-gray-100 whitespace-pre-wrap">{{ $achievement->description }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    @if($achievement->photo)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Photo</label>
                            <img src="{{ $achievement->photo_url }}" alt="{{ $achievement->title }}" class="h-48 w-full rounded object-cover">
                        </div>
                    @endif
                    @if($achievement->evidence_file)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Evidence</label>
                            <a href="{{ $achievement->evidence_file_url }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                View Evidence File
                            </a>
                        </div>
                    @endif
                </div>

                @if($achievement->review_notes)
                    <div class="p-4 bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-md mb-6">
                        <h4 class="text-sm font-medium text-orange-800 dark:text-orange-200 mb-1">Previous Review Notes</h4>
                        <p class="text-sm text-orange-700 dark:text-orange-300">{{ $achievement->review_notes }}</p>
                    </div>
                @endif
            </div>

            @if($achievement->isReviewable())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Review Actions</h3>

                    @if($achievement->status->value === 'submitted')
                        <form action="{{ route('achievement-reviews.start-review', $achievement) }}" method="POST" class="mb-4">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Start Review') }}
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('achievement-reviews.approve', $achievement) }}" method="POST" class="mb-4">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Approve') }}
                        </button>
                    </form>

                    <form action="{{ route('achievement-reviews.request-revision', $achievement) }}" method="POST" class="mb-4" x-data="{ showNotes: false }">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Revision Notes *</label>
                            <textarea name="review_notes" rows="3" placeholder="Please describe what needs to be revised..."
                                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required>{{ old('review_notes') }}</textarea>
                            @error('review_notes')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-orange-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Request Revision') }}
                        </button>
                    </form>

                    <form action="{{ route('achievement-reviews.reject', $achievement) }}" method="POST" class="mb-4" x-data="{ showNotes: false }">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Rejection Reason *</label>
                            <textarea name="review_notes" rows="3" placeholder="Please describe why this achievement is being rejected..."
                                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required>{{ old('review_notes') }}</textarea>
                            @error('review_notes')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Reject') }}
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
