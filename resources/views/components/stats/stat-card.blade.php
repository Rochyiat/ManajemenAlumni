@props(['title', 'value', 'icon' => '📊', 'color' => 'blue', 'link' => null, 'subtitle' => null])

@php
    $colorClasses = [
        'blue' => 'bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400',
        'green' => 'bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400',
        'yellow' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-600 dark:text-yellow-400',
        'purple' => 'bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400',
        'red' => 'bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-400',
        'indigo' => 'bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400',
        'pink' => 'bg-pink-100 dark:bg-pink-900 text-pink-600 dark:text-pink-400',
        'gray' => 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400',
    ];
@endphp

<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
    <div class="flex items-center">
        <div class="p-3 rounded-full {{ $colorClasses[$color] ?? $colorClasses['blue'] }}">
            <span class="text-2xl">{{ $icon }}</span>
        </div>
        <div class="ml-4 flex-1">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $title }}</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $value }}</p>
            @if($subtitle)
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $subtitle }}</p>
            @endif
        </div>
        @if($link)
            <a href="{{ $link }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">View →</a>
        @endif
    </div>
</div>
