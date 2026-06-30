<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Job Vacancy') }}
            </h2>
            <a href="{{ route('public-jobs.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Back to Jobs') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex items-start gap-6">
                    @if($job->company_logo)
                        <img src="{{ $job->company_logo_url }}" alt="{{ $job->company_name }}" class="h-20 w-20 rounded object-cover">
                    @else
                        <div class="h-20 w-20 rounded bg-gray-300 dark:bg-gray-600 flex items-center justify-center">
                            <span class="text-2xl font-medium text-gray-600 dark:text-gray-300">{{ strtoupper(substr($job->company_name, 0, 1)) }}</span>
                        </div>
                    @endif
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-1">{{ $job->title }}</h3>
                        <p class="text-lg text-gray-600 dark:text-gray-400">{{ $job->company_name }}</p>
                        <div class="flex flex-wrap gap-2 mt-3">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">{{ $job->employment_type_label }}</span>
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">{{ $job->work_mode_label }}</span>
                            @if($job->location)
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">{{ $job->location }}</span>
                            @endif
                            @if($job->industry)
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">{{ $job->industry }}</span>
                            @endif
                            @if($job->is_expired)
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200">Expired</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Description</h4>
                        <div class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $job->description }}</div>
                    </div>

                    @if($job->requirements)
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Requirements</h4>
                            <div class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $job->requirements }}</div>
                        </div>
                    @endif

                    @if($job->benefits)
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Benefits</h4>
                            <div class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $job->benefits }}</div>
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Job Details</h4>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Salary Range</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $job->salary_range_display ?? 'Not specified' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Experience Level</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $job->experience_level ?? 'Not specified' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Education</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $job->education_requirement ?? 'Not specified' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Deadline</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">
                                    {{ $job->deadline?->format('M d, Y') ?? 'No deadline' }}
                                    @if($job->is_expired)
                                        <span class="ml-1 text-orange-600 font-medium">(Expired)</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Contact Information</h4>
                        <dl class="space-y-3">
                            @if($job->contact_email)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt>
                                    <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $job->contact_email }}</dd>
                                </div>
                            @endif
                            @if($job->contact_phone)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone</dt>
                                    <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $job->contact_phone }}</dd>
                                </div>
                            @endif
                            @if($job->application_url)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Apply</dt>
                                    <dd class="text-sm">
                                        <a href="{{ $job->application_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 underline">Apply Now</a>
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>

            @if($relatedJobs->isNotEmpty())
                <div class="mt-8">
                    <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Related Jobs</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($relatedJobs as $related)
                            <a href="{{ route('public-jobs.show', $related) }}" class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow duration-200 p-4">
                                <div class="flex items-center gap-3">
                                    @if($related->company_logo)
                                        <img src="{{ $related->company_logo_url }}" alt="{{ $related->company_name }}" class="h-10 w-10 rounded object-cover">
                                    @else
                                        <div class="h-10 w-10 rounded bg-gray-300 dark:bg-gray-600 flex items-center justify-center">
                                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ strtoupper(substr($related->company_name, 0, 1)) }}</span>
                                        </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <h5 class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">{{ $related->title }}</h5>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $related->company_name }} - {{ $related->location ?? 'N/A' }}</p>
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
