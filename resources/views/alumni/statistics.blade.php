<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Statistics') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <x-stats.stat-card title="Tracer Study" :value="$stats['tracer_status'] ? 'Completed' : 'Not Filled'" icon="📋" :color="$stats['tracer_status'] ? 'green' : 'yellow'" />
                <x-stats.stat-card title="My Achievements" :value="$stats['achievement_count']" icon="🏆" color="blue" />
                <x-stats.stat-card title="Legalization Requests" :value="$stats['legalization_count']" icon="📄" color="purple" />
                <x-stats.stat-card title="Completed Legalizations" :value="$stats['legalization_completed']" icon="✅" color="green" />
            </div>

            @if($stats['tracer_status'])
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Tracer Study Summary</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ ucfirst($stats['tracer_status']->status) }}</p>
                        </div>
                        @if($stats['tracer_status']->company_name)
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Company</p>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $stats['tracer_status']->company_name }}</p>
                            </div>
                        @endif
                        @if($stats['tracer_status']->job_position)
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Position</p>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $stats['tracer_status']->job_position }}</p>
                            </div>
                        @endif
                        @if($stats['tracer_status']->college_name)
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">University</p>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $stats['tracer_status']->college_name }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('tracer-study.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">View Full Tracer Study →</a>
                    </div>
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Tracer Study Not Yet Filled</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Please complete your tracer study to help us track alumni career paths.</p>
                    <a href="{{ route('tracer-study.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Fill Tracer Study
                    </a>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Quick Links</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('my-achievements.index') }}" class="block p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:shadow-md transition-shadow">
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">My Achievements</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">View and manage your achievements</p>
                    </a>
                    <a href="{{ route('my-legalizations.index') }}" class="block p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:shadow-md transition-shadow">
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Online Legalization</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Request document legalization</p>
                    </a>
                    <a href="{{ route('public-jobs.index') }}" class="block p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:shadow-md transition-shadow">
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Career Portal</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Browse job vacancies</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
