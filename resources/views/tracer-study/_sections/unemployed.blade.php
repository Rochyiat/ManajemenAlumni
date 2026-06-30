<div x-show="status === 'belum_bekerja'" x-transition class="mt-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6" style="display: none;">
    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Unemployment Information</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reason</label>
            <input type="text" name="unemployed_reason" value="{{ old('unemployed_reason', $existing?->unemployed_reason) }}" placeholder="e.g., Still looking, Further study plans"
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Looking for Work?</label>
            <select name="is_looking_for_work" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                <option value="">Select</option>
                <option value="1" {{ old('is_looking_for_work', $existing?->is_looking_for_work) == '1' ? 'selected' : '' }}>Yes</option>
                <option value="0" {{ old('is_looking_for_work', $existing?->is_looking_for_work) == '0' ? 'selected' : '' }}>No</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Details</label>
            <textarea name="unemployed_details" rows="3" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" placeholder="Additional details about your current situation">{{ old('unemployed_details', $existing?->unemployed_details) }}</textarea>
        </div>
    </div>
</div>
