<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Job Vacancy Detail') }}
            </h2>
            <div class="flex items-center gap-2">
                @can('edit jobs')
                    @if($job->status !== 'closed')
                        <a href="{{ route('jobs.edit', $job) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Edit') }}
                        </a>
                    @endif
                @endcan
                <a href="{{ route('jobs.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Back') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded relative bg-green-100 border border-green-300 text-green-700" role="alert">
                    {{ session('success') }}
                </div>
            @endif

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
                        <div class="flex items-center gap-2 mb-2">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $job->title }}</h3>
                            @if($job->status === 'published')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Published</span>
                            @elseif($job->status === 'draft')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Draft</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Closed</span>
                            @endif
                            @if($job->is_expired)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">Expired</span>
                            @endif
                        </div>
                        <p class="text-lg text-gray-600 dark:text-gray-400">{{ $job->company_name }}</p>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">{{ $job->employment_type_label }}</span>
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">{{ $job->work_mode_label }}</span>
                            @if($job->location)
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">{{ $job->location }}</span>
                            @endif
                            @if($job->industry)
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">{{ $job->industry }}</span>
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
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Published</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $job->published_at?->format('M d, Y H:i') ?? 'Not published' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Posted By</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $job->creator?->name ?? 'N/A' }}</dd>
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
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Apply URL</dt>
                                    <dd class="text-sm">
                                        <a href="{{ $job->application_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 underline">{{ $job->application_url }}</a>
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
