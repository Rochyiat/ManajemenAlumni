<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Legalization Review') }}
            </h2>
            <a href="{{ route('legalization-workflow.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Back to Queue') }}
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

            @if($legalization->rejection_reason)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <h3 class="text-lg font-medium text-red-700 dark:text-red-400 mb-2">Rejection Reason</h3>
                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ $legalization->rejection_reason }}</p>
                </div>
            @endif

            @if($legalization->verification_notes)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <h3 class="text-lg font-medium text-blue-700 dark:text-blue-400 mb-2">Verification Notes</h3>
                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ $legalization->verification_notes }}</p>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Actions</h3>
                <div class="flex flex-wrap gap-3">
                    @if($legalization->status->value === 'submitted')
                        <form action="{{ route('legalization-workflow.start-review', $legalization) }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Start Verification
                            </button>
                        </form>
                    @endif

                    @if($legalization->status->value === 'document_verification')
                        <button onclick="document.getElementById('verify-modal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Verify
                        </button>
                        <button onclick="document.getElementById('revision-modal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Request Revision
                        </button>
                        <button onclick="document.getElementById('reject-modal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Reject
                        </button>
                    @endif

                    @if($legalization->status->value === 'verified')
                        <button onclick="document.getElementById('processing-modal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Start Processing
                        </button>
                    @endif

                    @if($legalization->status->value === 'processing')
                        <form action="{{ route('legalization-workflow.mark-ready', $legalization) }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Mark Ready for Pickup
                            </button>
                        </form>
                    @endif

                    @if($legalization->status->value === 'ready_for_pickup')
                        <button onclick="document.getElementById('complete-modal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Complete
                        </button>
                    @endif

                    @if(in_array($legalization->status->value, ['completed']))
                        <form action="{{ route('legalization-workflow.archive', $legalization) }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Archive
                            </button>
                        </form>
                        <form action="{{ route('legalization-workflow.reopen', $legalization) }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Reopen
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Verify Modal --}}
    <div id="verify-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Verify Document</h3>
            <form action="{{ route('legalization-workflow.verify', $legalization) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes (optional)</label>
                    <textarea name="notes" rows="3" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('verify-modal').classList.add('hidden')" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 rounded-md text-sm">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm">Confirm Verify</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Revision Modal --}}
    <div id="revision-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Request Revision</h3>
            <form action="{{ route('legalization-workflow.request-revision', $legalization) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reason *</label>
                    <textarea name="reason" rows="3" required class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('revision-modal').classList.add('hidden')" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 rounded-md text-sm">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-md text-sm">Send Revision Request</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Reject Modal --}}
    <div id="reject-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Reject Request</h3>
            <form action="{{ route('legalization-workflow.reject', $legalization) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reason *</label>
                    <textarea name="reason" rows="3" required class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('reject-modal').classList.add('hidden')" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 rounded-md text-sm">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm">Confirm Reject</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Processing Modal --}}
    <div id="processing-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Start Processing</h3>
            <form action="{{ route('legalization-workflow.start-processing', $legalization) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes (optional)</label>
                    <textarea name="notes" rows="3" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('processing-modal').classList.add('hidden')" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 rounded-md text-sm">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm">Start Processing</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Complete Modal --}}
    <div id="complete-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Complete Request</h3>
            <form action="{{ route('legalization-workflow.complete', $legalization) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes (optional)</label>
                    <textarea name="notes" rows="3" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('complete-modal').classList.add('hidden')" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 rounded-md text-sm">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm">Confirm Complete</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
