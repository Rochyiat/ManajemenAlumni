@php
    $achievementItem = $achievement ?? null;
@endphp

<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Basic Information</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alumni *</label>
            <select name="alumni_id" required class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                <option value="">Select Alumni</option>
                @foreach($alumni as $a)
                    <option value="{{ $a->id }}" {{ old('alumni_id', $achievementItem?->alumni_id ?? '') == $a->id ? 'selected' : '' }}>{{ $a->full_name }}</option>
                @endforeach
            </select>
            @error('alumni_id')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title *</label>
            <input type="text" name="title" value="{{ old('title', $achievementItem?->title ?? '') }}" required
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
            @error('title')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
            <textarea name="description" rows="4" placeholder="Describe the achievement..."
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">{{ old('description', $achievementItem?->description ?? '') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Achievement Details</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Achievement Type *</label>
            <select name="achievement_type" required class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                <option value="">Select Type</option>
                @foreach($types as $type)
                    <option value="{{ $type['value'] }}" {{ old('achievement_type', $achievementItem?->achievement_type?->value ?? '') === $type['value'] ? 'selected' : '' }}>{{ $type['label'] }}</option>
                @endforeach
            </select>
            @error('achievement_type')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Achievement Level *</label>
            <select name="achievement_level" required class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                <option value="">Select Level</option>
                @foreach($levels as $level)
                    <option value="{{ $level['value'] }}" {{ old('achievement_level', $achievementItem?->achievement_level?->value ?? '') === $level['value'] ? 'selected' : '' }}>{{ $level['label'] }}</option>
                @endforeach
            </select>
            @error('achievement_level')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Organization</label>
            <input type="text" name="organization" value="{{ old('organization', $achievementItem?->organization ?? '') }}" placeholder="e.g. Ministry of Education"
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
            @error('organization')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Year</label>
            <input type="number" name="year" value="{{ old('year', $achievementItem?->year ?? '') }}" min="1900" max="{{ date('Y') + 1 }}" placeholder="e.g. 2025"
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
            @error('year')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Achievement Date</label>
            <input type="date" name="achievement_date" value="{{ old('achievement_date', $achievementItem?->achievement_date?->format('Y-m-d') ?? '') }}"
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
            @error('achievement_date')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex items-end">
            <label class="flex items-center">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $achievementItem?->is_featured ?? false) ? 'checked' : '' }}
                    class="rounded border-gray-300 dark:border-gray-700 text-indigo-600 focus:ring-indigo-500 dark:bg-gray-900">
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Featured Achievement</span>
            </label>
        </div>
    </div>
</div>

<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Photo & Evidence</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Upload Photo</label>
            <input type="file" name="photo" accept="image/jpg,image/jpeg,image/png,image/webp"
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Max 2MB. JPG, JPEG, PNG, WEBP.</p>
            @error('photo')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            @if(! empty($achievementItem?->photo))
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Current Photo</label>
                <img src="{{ $achievementItem->photo_url }}" alt="Current photo" class="h-32 w-48 rounded object-cover">
            @endif
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Upload Evidence</label>
            <input type="file" name="evidence_file" accept="application/pdf,image/jpg,image/jpeg,image/png,image/webp"
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Max 5MB. PDF, JPG, JPEG, PNG, WEBP.</p>
            @error('evidence_file')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            @if(! empty($achievementItem?->evidence_file))
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Current Evidence</label>
                <a href="{{ $achievementItem->evidence_file_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                    View Evidence File
                </a>
            @endif
        </div>
    </div>
</div>

@if(isset($achievementItem))
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Status</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
            <p class="text-sm text-gray-900 dark:text-gray-100">{{ $achievementItem->status_label }}</p>
        </div>
        @if($achievementItem->is_published)
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Published</label>
                <p class="text-sm text-gray-900 dark:text-gray-100">Yes</p>
            </div>
        @endif
        @if($achievementItem->review_notes)
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Review Notes</label>
                <p class="text-sm text-gray-900 dark:text-gray-100">{{ $achievementItem->review_notes }}</p>
            </div>
        @endif
    </div>
</div>
@endif

<div class="flex justify-end">
    <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
        {{ __('Save') }}
    </button>
</div>
