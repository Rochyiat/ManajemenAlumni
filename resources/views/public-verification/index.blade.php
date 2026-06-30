<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Document Verification') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                <div class="text-4xl mb-4">🔍</div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">QR Verification Portal</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                    This feature will allow public verification of legalized documents via QR code scanning.
                    Coming soon in a future release.
                </p>
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Verification Code</p>
                    <p class="text-sm font-mono font-medium text-gray-900 dark:text-gray-100">{{ $code }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
