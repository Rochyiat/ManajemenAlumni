<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Legalization Detail - Admin') }}
            </h2>
            <div class="flex gap-3">
                <a href="{{ route('admin-legalizations.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Back to List') }}
                </a>
                @if($legalization->status->value === 'draft')
                    <form action="{{ route('admin-legalizations.destroy', $legalization) }}" method="POST" onsubmit="return confirm('Permanently delete this request?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Delete
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded relative bg-green-100 border border-green-300 text-green-700" role="alert">{{ session('success') }}</div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $legalization->request_number }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Created: {{ $legalization->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $legalization->status_badge_class }}">
                        {{ $legalization->status_label }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Alumni</h4>
                        <p class="text-sm text-gray-900 dark:text-gray-100">{{ $legalization->alumni?->full_name ?? '-' }}</p>
                        @if($legalization->alumni)
                            <p class="text-xs text-gray-500 dark:text-gray-400">NIM: {{ $legalization->alumni->nim }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Department: {{ $legalization->alumni->department?->name ?? '-' }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Year: {{ $legalization->alumni->graduationYear?->year ?? '-' }}</p>
                        @endif
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Document</h4>
                        <p class="text-sm text-gray-900 dark:text-gray-100">{{ $legalization->document_type_label }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Number: {{ $legalization->document_number ?: '-' }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Copies: {{ $legalization->copies }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Purpose: {{ $legalization->purpose ?: '-' }}</p>
                    </div>
                </div>

                @if($legalization->uploaded_document)
                    <div class="mt-4">
                        <a href="{{ $legalization->uploaded_document_url }}" target="_blank" class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                            📄 View Uploaded Document
                        </a>
                    </div>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Timeline</h3>
                <div class="relative">
                    <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200 dark:bg-gray-700"></div>
                    <ol class="space-y-6">
                        @foreach($legalization->timeline as $event)
                            <li class="relative pl-10">
                                <div class="absolute left-2.5 top-1 w-3 h-3 rounded-full
                                    @if($event['completed']) bg-green-500
                                    @elseif($event['current']) bg-indigo-600 animate-pulse
                                    @else bg-gray-300 dark:bg-gray-600
                                    @endif">
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100 {{ $event['completed'] || $event['current'] ? '' : 'text-gray-400 dark:text-gray-500' }}">
                                        {{ $event['label'] }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        @if($event['current'])
                                            In progress
                                        @elseif($event['completed'])
                                            {{ $event['date'] ? $event['date']->format('d M Y, H:i') : 'Completed' }}
                                        @else
                                            Pending
                                        @endif
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            @if($legalization->verification_notes)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <h3 class="text-lg font-medium text-blue-700 dark:text-blue-400 mb-2">Verification Notes</h3>
                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ $legalization->verification_notes }}</p>
                </div>
            @endif

            @if($legalization->rejection_reason)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <h3 class="text-lg font-medium text-red-700 dark:text-red-400 mb-2">Rejection Reason</h3>
                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ $legalization->rejection_reason }}</p>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Processing Info</h3>
                <dl class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Verified By</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $legalization->verifier?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Processed By</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $legalization->processor?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Completed By</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $legalization->completer?->name ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
