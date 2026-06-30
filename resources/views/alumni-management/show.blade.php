<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Alumni Detail') }} - {{ $alumni->full_name }}
            </h2>
            <div class="flex items-center gap-2">
                @can('update alumni', $alumni)
                    <a href="{{ route('alumni-management.edit', $alumni) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        {{ __('Edit') }}
                    </a>
                @endcan
                <a href="{{ route('alumni-management.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Profile Photo & Summary --}}
                <div class="md:col-span-1">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-center">
                            @if($alumni->profile_photo)
                                <img src="{{ $alumni->profile_photo_url }}" alt="{{ $alumni->full_name }}" class="h-32 w-32 rounded-full object-cover mx-auto mb-4">
                            @else
                                <div class="h-32 w-32 rounded-full bg-gray-300 dark:bg-gray-600 flex items-center justify-center mx-auto mb-4">
                                    <span class="text-4xl font-bold text-gray-600 dark:text-gray-300">{{ strtoupper(substr($alumni->full_name, 0, 1)) }}</span>
                                </div>
                            @endif
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ $alumni->full_name }}</h3>
                            @if($alumni->employment_status)
                                <span class="mt-2 inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    {{ $alumni->employment_status === 'bekerja' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $alumni->employment_status === 'kuliah' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $alumni->employment_status === 'wirausaha' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $alumni->employment_status === 'belum_bekerja' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ ucfirst(str_replace('_', ' ', $alumni->employment_status)) }}
                                </span>
                            @endif
                            @if($alumni->user)
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ $alumni->user->email }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 space-y-6">
                    {{-- Personal Information --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Personal Information</h3>
                            <dl class="grid grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">NIS</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->nis ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">NISN</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->nisn }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Gender</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->gender ? ucfirst($alumni->gender) : '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Birth Place, Date</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->birth_place ? $alumni->birth_place . ', ' : '' }}{{ $alumni->birth_date?->format('d M Y') ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->phone ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->email ?: '-' }}</dd>
                                </div>
                                <div class="col-span-2">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Address</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->address ?: '-' }}</dd>
                                </div>
                                @if($alumni->bio)
                                    <div class="col-span-2">
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Bio</dt>
                                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->bio }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>

                    {{-- Academic Information --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Academic Information</h3>
                            <dl class="grid grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Department</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->department?->name ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Graduation Year</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->graduationYear?->year ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Class</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->schoolClass?->name ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Education Level</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->education_level ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">University</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->current_university ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Major</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->major ?: '-' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    {{-- Employment Information --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Employment Information</h3>
                            <dl class="grid grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->employment_status ? ucfirst(str_replace('_', ' ', $alumni->employment_status)) : '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Company</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->company_name ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Position</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->job_position ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Salary</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $alumni->salary ? 'Rp ' . number_format($alumni->salary, 0, ',', '.') : '-' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    {{-- Contact & Social --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Contact & Social</h3>
                            <dl class="grid grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">LinkedIn</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                        @if($alumni->linkedin)
                                            <a href="{{ $alumni->linkedin }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">{{ $alumni->linkedin }}</a>
                                        @else
                                            -
                                        @endif
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Instagram</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                        @if($alumni->instagram)
                                            <a href="https://instagram.com/{{ ltrim($alumni->instagram, '@') }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">{{ $alumni->instagram }}</a>
                                        @else
                                            -
                                        @endif
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
