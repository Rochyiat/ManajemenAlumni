<div x-show="status === 'bekerja'" x-transition class="mt-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6" style="display: none;">
    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Employment Information</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Company Name *</label>
            <input type="text" name="company_name" value="{{ old('company_name', $existing?->company_name) }}"
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
            @error('company_name')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Job Position *</label>
            <input type="text" name="job_position" value="{{ old('job_position', $existing?->job_position) }}"
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
            @error('job_position')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Employment Sector</label>
            <input type="text" name="employment_sector" value="{{ old('employment_sector', $existing?->employment_sector) }}"
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Salary Range (Rp) *</label>
            <input type="number" name="salary_range" value="{{ old('salary_range', $existing?->salary_range) }}" min="0"
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
            @error('salary_range')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Employment Duration</label>
            <input type="text" name="employment_duration" value="{{ old('employment_duration', $existing?->employment_duration) }}" placeholder="e.g., 2 years"
                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Related to Major? *</label>
            <select name="is_job_related_to_major" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                <option value="">Select</option>
                <option value="1" {{ old('is_job_related_to_major', $existing?->is_job_related_to_major) == '1' ? 'selected' : '' }}>Yes</option>
                <option value="0" {{ old('is_job_related_to_major', $existing?->is_job_related_to_major) == '0' ? 'selected' : '' }}>No</option>
            </select>
            @error('is_job_related_to_major')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Company Address</label>
            <textarea name="company_address" rows="2" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">{{ old('company_address', $existing?->company_address) }}</textarea>
        </div>
    </div>
</div>
