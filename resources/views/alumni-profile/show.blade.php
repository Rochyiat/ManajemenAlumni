<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded relative bg-green-100 border border-green-300 text-green-700" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Profile Header --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row items-center gap-6" x-data="{ showUpload: false }">
                        <div class="relative">
                            @if($alumni->profile_photo)
                                <img src="{{ $alumni->profile_photo_url }}" alt="{{ $alumni->full_name }}" class="h-24 w-24 rounded-full object-cover">
                            @else
                                <div class="h-24 w-24 rounded-full bg-gray-300 dark:bg-gray-600 flex items-center justify-center">
                                    <span class="text-3xl font-bold text-gray-600 dark:text-gray-300">{{ strtoupper(substr($alumni->full_name, 0, 1)) }}</span>
                                </div>
                            @endif
                            <button @click="showUpload = true" class="absolute bottom-0 right-0 bg-gray-800 text-white rounded-full p-1.5 hover:bg-gray-700">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </button>

                            <div x-show="showUpload" x-transition class="fixed inset-0 z-50 flex items-center justify-center" style="display: none;">
                                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="showUpload = false"></div>
                                <div class="relative bg-white dark:bg-gray-800 rounded-lg p-6 max-w-sm w-full mx-4">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Upload Photo</h3>
                                    <form action="{{ route('alumni-profile.upload-photo') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="file" name="photo" accept="image/jpg,image/jpeg,image/png,image/webp" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-800 file:text-white hover:file:bg-gray-700 mb-4">
                                        @error('photo')
                                            <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                                        @enderror
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Max 2 MB. Accepted: jpg, jpeg, png, webp</p>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="showUpload = false" class="px-3 py-1.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md text-sm">Cancel</button>
                                            <button type="submit" class="px-3 py-1.5 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">Upload</button>
                                        </div>
                                    </form>
                                    @if($alumni->profile_photo)
                                        <form action="{{ route('alumni-profile.remove-photo') }}" method="POST" class="mt-3">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full px-3 py-1.5 bg-red-600 text-white rounded-md text-sm hover:bg-red-700">Remove Photo</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="text-center sm:text-left flex-1">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $alumni->full_name }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $alumni->department?->name }} | {{ $alumni->graduationYear?->year }}</p>
                            @if($alumni->employment_status)
                                <span class="mt-1 inline-flex px-2 py-0.5 text-xs font-semibold rounded-full
                                    {{ $alumni->employment_status === 'bekerja' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $alumni->employment_status === 'kuliah' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $alumni->employment_status === 'wirausaha' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $alumni->employment_status === 'belum_bekerja' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ ucfirst(str_replace('_', ' ', $alumni->employment_status)) }}
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('alumni-profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Edit Profile') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Personal Info --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Personal Information</h3>
                        <dl class="space-y-3">
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">NIS</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $alumni->nis ?: '-' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">NISN</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $alumni->nisn }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Gender</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $alumni->gender ? ucfirst($alumni->gender) : '-' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Birth</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $alumni->birth_place ? $alumni->birth_place . ', ' : '' }}{{ $alumni->birth_date?->format('d M Y') ?: '-' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Phone</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $alumni->phone ?: '-' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Address</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100 text-right max-w-[200px]">{{ $alumni->address ?: '-' }}</dd>
                            </div>
                            @if($alumni->bio)
                                <div>
                                    <dt class="text-sm text-gray-500 dark:text-gray-400 mb-1">Bio</dt>
                                    <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $alumni->bio }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>

                {{-- Employment --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Employment</h3>
                        <dl class="space-y-3">
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Status</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $alumni->employment_status ? ucfirst(str_replace('_', ' ', $alumni->employment_status)) : '-' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Company</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $alumni->company_name ?: '-' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Position</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $alumni->job_position ?: '-' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Salary</dt>
                                <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $alumni->salary ? 'Rp ' . number_format($alumni->salary, 0, ',', '.') : '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                {{-- Documents --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg md:col-span-2" x-data="{ showDocModal: false }">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Supporting Documents</h3>
                            <button @click="showDocModal = true" class="inline-flex items-center px-3 py-1.5 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white transition ease-in-out duration-150">
                                {{ __('Upload Document') }}
                            </button>
                        </div>

                        @if($alumni->documents->isEmpty())
                            <div class="text-center py-8">
                                <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No documents uploaded yet.</p>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                @foreach($alumni->documents as $doc)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-md">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <svg class="h-5 w-5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span class="text-sm text-gray-900 dark:text-gray-100 truncate">{{ $doc->document_name }}</span>
                                        </div>
                                        <div class="flex items-center gap-1 shrink-0">
                                            <a href="{{ $doc->file_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 text-xs">View</a>
                                            <form action="{{ route('alumni-profile.delete-document', $doc->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this document?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400 text-xs">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Upload Document Modal (inside x-data scope) --}}
                    <div x-show="showDocModal" x-transition class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                        <div class="flex items-center justify-center min-h-screen px-4">
                            <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="showDocModal = false"></div>
                            <div class="relative bg-white dark:bg-gray-800 rounded-lg max-w-md w-full mx-auto shadow-xl">
                                <div class="p-6">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Upload Document</h3>
                                    <form action="{{ route('alumni-profile.upload-document') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Document Name <span class="text-red-500">*</span></label>
                                            <input type="text" name="document_name" required placeholder="e.g. CV, Certificate, Portfolio"
                                                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        </div>
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">File <span class="text-red-500">*</span></label>
                                            <input type="file" name="file" required
                                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-800 file:text-white hover:file:bg-gray-700">
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Max 5 MB. Accepted: pdf, jpg, png, doc, docx</p>
                                        </div>
                                        <div class="flex justify-end gap-3">
                                            <button type="button" @click="showDocModal = false" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md text-sm">Cancel</button>
                                            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">Upload</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
