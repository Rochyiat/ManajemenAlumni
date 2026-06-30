<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Import Alumni from CSV') }}
            </h2>
            <a href="{{ route('alumni-management.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Back to List') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Upload CSV File</h3>

                    <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-md">
                        <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200 mb-2">CSV Format Requirements:</h4>
                        <p class="text-sm text-blue-700 dark:text-blue-300 mb-2">The CSV file should have the following columns (headers required):</p>
                        <code class="block text-xs text-blue-600 dark:text-blue-400 bg-blue-100 dark:bg-blue-900/40 p-2 rounded">
                            full_name, email, nisn, nis, phone, gender, department, graduation_year, class, employment_status
                        </code>
                        <ul class="mt-2 text-xs text-blue-700 dark:text-blue-300 list-disc list-inside">
                            <li><strong>full_name</strong> and <strong>email</strong> and <strong>nisn</strong> are required</li>
                            <li>Duplicate emails will be skipped automatically</li>
                            <li>All imported accounts use default password: <code>password</code></li>
                            <li>Valid gender values: male, female, l, p, laki-laki, perempuan</li>
                            <li>Valid employment_status values: bekerja, kuliah, wirausaha, belum_bekerja</li>
                        </ul>
                    </div>

                    <form action="{{ route('alumni-management.import.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select CSV File</label>
                            <input type="file" name="csv_file" accept=".csv,.txt" required
                                class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-800 file:text-white dark:file:bg-gray-200 dark:file:text-gray-800 hover:file:bg-gray-700 dark:hover:file:bg-gray-300">
                            @error('csv_file')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <a href="{{ route('alumni-management.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md text-sm font-medium hover:bg-gray-300 dark:hover:bg-gray-600">
                                Cancel
                            </a>
                            <button type="submit" class="px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-sm font-medium hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
