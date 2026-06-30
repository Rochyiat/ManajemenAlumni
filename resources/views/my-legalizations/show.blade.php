<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Legalization Request Detail') }}
            </h2>
            <a href="{{ route('my-legalizations.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Back to List') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded relative bg-green-100 border border-green-300 text-green-700" role="alert">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 px-4 py-3 rounded relative bg-red-100 border border-red-300 text-red-700" role="alert">{{ session('error') }}</div>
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
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Document Type</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $legalization->document_type_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Document Number</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $legalization->document_number ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Copies</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $legalization->copies }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Purpose</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $legalization->purpose ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Estimated Ready</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $legalization->estimated_ready_date ? $legalization->estimated_ready_date->format('d M Y') : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Notes</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $legalization->notes ?: '-' }}</dd>
                    </div>
                </dl>
                @if($legalization->uploaded_document)
                    <div class="mt-4">
                        <a href="{{ $legalization->uploaded_document_url }}" target="_blank" class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                            📄 View Uploaded Document
                        </a>
                    </div>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Status Timeline</h3>
                <div class="relative">
                    <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200 dark:bg-gray-700"></div>
                    <ol class="space-y-6">
                        @foreach($legalization->timeline as $index => $event)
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

            @if($legalization->rejection_reason)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <h3 class="text-lg font-medium text-red-700 dark:text-red-400 mb-2">Rejection Reason</h3>
                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ $legalization->rejection_reason }}</p>
                </div>
            @endif

            @if($legalization->isSubmittable() || $legalization->isCancellable())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Actions</h3>
                    <div class="flex gap-3">
                        @if($legalization->isSubmittable())
                            <form action="{{ route('my-legalizations.submit', $legalization) }}" method="POST" onsubmit="return confirm('Submit this request for review?');">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Submit
                                </button>
                            </form>
                        @endif
                        @if($legalization->isCancellable())
                            <form action="{{ route('my-legalizations.cancel', $legalization) }}" method="POST" onsubmit="return confirm('Cancel this request?');">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Cancel
                                </button>
                            </form>
                        @endif
                        @if(in_array($legalization->status->value, ['draft', 'rejected']))
                            <a href="{{ route('my-legalizations.edit', $legalization) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Edit
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
