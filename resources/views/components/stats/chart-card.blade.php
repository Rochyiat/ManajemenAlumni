@props(['title', 'id', 'type' => 'bar', 'height' => '300'])

<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ $title }}</h3>
    <div style="position: relative; height: {{ $height }}px;">
        <canvas id="{{ $id }}"></canvas>
    </div>
</div>
