<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Tracer Study') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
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

            @if($tracerStudy)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Tracer Study Response</h3>
                        @if($tracerStudy->is_locked)
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                Locked
                            </span>
                        @else
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                Submitted
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                @if($tracerStudy->status === 'bekerja')
                                    Working
                                @elseif($tracerStudy->status === 'kuliah')
                                    College
                                @elseif($tracerStudy->status === 'wirausaha')
                                    Entrepreneur
                                @else
                                    Unemployed
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Submitted At</p>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                {{ $tracerStudy->submitted_at?->format('M d, Y H:i') ?? '-' }}
                            </p>
                        </div>
                    </div>

                    @if($tracerStudy->isCollege())
                        <div class="border-t dark:border-gray-700 pt-6">
                            <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-4">College Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">College Name</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->college_name ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Major</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->college_major ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Degree</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->college_degree ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Address</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->college_address ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($tracerStudy->isEmployed())
                        <div class="border-t dark:border-gray-700 pt-6">
                            <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-4">Employment Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Company Name</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->company_name ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Job Position</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->job_position ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Sector</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->employment_sector ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Salary Range</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $tracerStudy->salary_range ? 'Rp ' . number_format($tracerStudy->salary_range, 0, ',', '.') : '-' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Duration</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->employment_duration ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Related to Major</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $tracerStudy->is_job_related_to_major ? 'Yes' : 'No' }}
                                    </p>
                                </div>
                                <div class="md:col-span-2">
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Company Address</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->company_address ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($tracerStudy->isEntrepreneur())
                        <div class="border-t dark:border-gray-700 pt-6">
                            <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-4">Entrepreneurship Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Business Name</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->business_name ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Business Type</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->business_type ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Sector</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->business_sector ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Revenue</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $tracerStudy->business_revenue ? 'Rp ' . number_format($tracerStudy->business_revenue, 0, ',', '.') : '-' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Employees</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->business_employees ?? '-' }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Address</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->business_address ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($tracerStudy->isUnemployed())
                        <div class="border-t dark:border-gray-700 pt-6">
                            <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-4">Unemployment Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Reason</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->unemployed_reason ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Looking for Work</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $tracerStudy->is_looking_for_work ? 'Yes' : 'No' }}
                                    </p>
                                </div>
                                <div class="md:col-span-2">
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Details</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->unemployed_details ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($tracerStudy->notes)
                        <div class="border-t dark:border-gray-700 pt-6 mt-6">
                            <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-2">Notes</h4>
                            <p class="text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->notes }}</p>
                        </div>
                    @endif

                    @if(! $tracerStudy->is_locked)
                        <div class="mt-6">
                            <a href="{{ route('tracer-study.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Update Response') }}
                            </a>
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No tracer study response yet</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Fill out the tracer study form to share your current status.</p>
                    <div class="mt-6">
                        <a href="{{ route('tracer-study.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Fill Tracer Study') }}
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
