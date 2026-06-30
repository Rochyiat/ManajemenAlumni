<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Alumni Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <p class="text-lg text-gray-600 dark:text-gray-400">Hello, {{ Auth::user()->name }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-500">Welcome to your alumni dashboard.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 dark:bg-blue-900">
                            <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Tracer Study</p>
                            <p class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $stats['tracer_study_status'] ? 'Completed' : 'Not Filled' }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 dark:bg-green-900">
                            <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Legalization</p>
                            <p class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $stats['legalization_count'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 dark:bg-yellow-900">
                            <svg class="h-6 w-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Vacancies</p>
                            <p class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $stats['active_vacancies'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 dark:bg-purple-900">
                            <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">My Submissions</p>
                            <p class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $stats['achievement_stats']['total_submissions'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Achievement Stats</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <p class="text-2xl font-bold text-yellow-600">{{ $stats['achievement_stats']['draft'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Draft</p>
                        </div>
                        <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <p class="text-2xl font-bold text-blue-600">{{ $stats['achievement_stats']['submitted'] + $stats['achievement_stats']['under_review'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Pending Review</p>
                        </div>
                        <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <p class="text-2xl font-bold text-orange-600">{{ $stats['achievement_stats']['needs_revision'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Needs Revision</p>
                        </div>
                        <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <p class="text-2xl font-bold text-green-600">{{ $stats['achievement_stats']['approved'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Approved</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('my-achievements.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('View My Achievements') }}
                        </a>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Profile Summary</h3>
                    @if($profile)
                        <div class="space-y-3">
                            <div>
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Name</p>
                                <p class="text-sm text-gray-900 dark:text-gray-100">{{ $profile['full_name'] }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Email</p>
                                <p class="text-sm text-gray-900 dark:text-gray-100">{{ $profile['email'] }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Department</p>
                                <p class="text-sm text-gray-900 dark:text-gray-100">{{ $profile['department'] ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Graduation Year</p>
                                <p class="text-sm text-gray-900 dark:text-gray-100">{{ $profile['graduation_year'] ?? 'N/A' }}</p>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">No profile data available.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Online Legalization</h3>
                    <a href="{{ route('my-legalizations.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">View All</a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['legalization_stats']['total'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Total</p>
                    </div>
                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-2xl font-bold text-blue-600">{{ $stats['legalization_stats']['pending'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Pending</p>
                    </div>
                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-2xl font-bold text-purple-600">{{ $stats['legalization_stats']['processing'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Processing</p>
                    </div>
                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-2xl font-bold text-green-600">{{ $stats['legalization_stats']['completed'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Completed</p>
                    </div>
                </div>
                <div>
                    <a href="{{ route('my-legalizations.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        {{ __('New Request') }}
                    </a>
                </div>
            </div>

            {{-- ── Quick Personal Reports ── --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">📁 Laporan Saya</h3>
                    <a href="{{ route('alumni.reports.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Semua Laporan →</a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <a href="{{ url('/my-export/profile') }}"
                       class="flex flex-col items-center p-4 bg-blue-50 dark:bg-blue-900/30 rounded-lg hover:bg-blue-100 transition text-center">
                        <span class="text-2xl mb-1">👤</span>
                        <span class="text-xs font-medium text-blue-700 dark:text-blue-300">Export Profil</span>
                    </a>
                    <a href="{{ url('/my-export/tracer') }}"
                       class="flex flex-col items-center p-4 bg-green-50 dark:bg-green-900/30 rounded-lg hover:bg-green-100 transition text-center">
                        <span class="text-2xl mb-1">📋</span>
                        <span class="text-xs font-medium text-green-700 dark:text-green-300">Export Tracer</span>
                    </a>
                    <a href="{{ url('/my-export/achievements') }}"
                       class="flex flex-col items-center p-4 bg-yellow-50 dark:bg-yellow-900/30 rounded-lg hover:bg-yellow-100 transition text-center">
                        <span class="text-2xl mb-1">🏆</span>
                        <span class="text-xs font-medium text-yellow-700 dark:text-yellow-300">Export Prestasi</span>
                    </a>
                    <a href="{{ url('/my-export/legalization') }}"
                       class="flex flex-col items-center p-4 bg-red-50 dark:bg-red-900/30 rounded-lg hover:bg-red-100 transition text-center">
                        <span class="text-2xl mb-1">📄</span>
                        <span class="text-xs font-medium text-red-700 dark:text-red-300">Export Legalisir</span>
                    </a>
                </div>
            </div>

            @if($recentSubmissions->isNotEmpty())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Recent Submissions</h3>
                        <a href="{{ route('my-achievements.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">View All</a>
                    </div>
                    <div class="space-y-3">
                        @foreach($recentSubmissions as $item)
                            <a href="{{ route('my-achievements.show', $item) }}" class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ $item->title }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $item->created_at->format('M d, Y') }}</p>
                                </div>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $item->status_badge }}">
                                    {{ $item->status_label }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($featuredAchievements->isNotEmpty())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Featured Achievements</h3>
                        <a href="{{ route('public-achievements.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">View All</a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($featuredAchievements as $item)
                            <a href="{{ route('public-achievements.show', $item->slug) }}" class="block">
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow duration-200 h-full">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $item->type_badge }}">
                                            {{ $item->type_label }}
                                        </span>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $item->level_badge }}">
                                            {{ $item->level_label }}
                                        </span>
                                    </div>
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 line-clamp-2 mb-2">{{ $item->title }}</h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $item->alumni?->full_name ?? 'Unknown' }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
