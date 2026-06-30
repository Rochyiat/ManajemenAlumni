<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Tracer Study Detail') }}
            </h2>
            <div class="flex items-center gap-2">
                @can('manage tracer study')
                    @if(! $tracerStudy->is_locked)
                        <form action="{{ route('tracer-study-admin.lock', $tracerStudy) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Lock') }}
                            </button>
                        </form>
                    @else
                        <form action="{{ route('tracer-study-admin.unlock', $tracerStudy) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Unlock') }}
                            </button>
                        </form>
                    @endif
                @endcan
                <a href="{{ route('tracer-study-admin.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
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

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Alumni Information</h3>
                    @if($tracerStudy->is_locked)
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Locked</span>
                    @else
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Unlocked</span>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Name</p>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->alumni->full_name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">NISN</p>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->alumni->nisn ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Department</p>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->alumni->department?->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Graduation Year</p>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->alumni->graduationYear?->year ?? '-' }}</p>
                    </div>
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
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->submitted_at?->format('M d, Y H:i') ?? '-' }}</p>
                    </div>
                </div>

                @if($tracerStudy->status === 'kuliah')
                    <div class="border-t dark:border-gray-700 pt-6 mb-6">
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

                @if($tracerStudy->status === 'bekerja')
                    <div class="border-t dark:border-gray-700 pt-6 mb-6">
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
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->salary_range ? 'Rp ' . number_format($tracerStudy->salary_range, 0, ',', '.') : '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Duration</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->employment_duration ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Related to Major</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->is_job_related_to_major ? 'Yes' : 'No' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Company Address</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->company_address ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($tracerStudy->status === 'wirausaha')
                    <div class="border-t dark:border-gray-700 pt-6 mb-6">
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
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->business_revenue ? 'Rp ' . number_format($tracerStudy->business_revenue, 0, ',', '.') : '-' }}</p>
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

                @if($tracerStudy->status === 'belum_bekerja')
                    <div class="border-t dark:border-gray-700 pt-6 mb-6">
                        <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-4">Unemployment Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Reason</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->unemployed_reason ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Looking for Work</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->is_looking_for_work ? 'Yes' : 'No' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Details</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->unemployed_details ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($tracerStudy->notes)
                    <div class="border-t dark:border-gray-700 pt-6">
                        <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-2">Notes</h4>
                        <p class="text-sm text-gray-900 dark:text-gray-100">{{ $tracerStudy->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
