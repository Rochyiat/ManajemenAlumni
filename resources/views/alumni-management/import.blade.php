<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="h5 mb-0 fw-semibold">{{ __('Import Alumni from CSV') }}</h2>
            <a href="{{ route('alumni-management.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to List
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-3">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-4">Upload CSV File</h6>

                        <div class="alert alert-info mb-4">
                            <h6 class="fw-semibold mb-2"><i class="bi bi-info-circle me-1"></i>CSV Format Requirements:</h6>
                            <p class="mb-2 small">The CSV file should have the following columns (headers required):</p>
                            <code class="d-block small p-2 bg-white rounded border mb-2">
                                full_name, email, nisn, nis, phone, gender, department, graduation_year, class, employment_status
                            </code>
                            <ul class="mb-0 small">
                                <li><strong>full_name</strong>, <strong>email</strong>, and <strong>nisn</strong> are required</li>
                                <li>Duplicate emails will be skipped automatically</li>
                                <li>All imported accounts use default password: <code>password</code></li>
                                <li>Valid gender values: male, female, l, p, laki-laki, perempuan</li>
                                <li>Valid employment_status values: bekerja, kuliah, wirausaha, belum_bekerja</li>
                            </ul>
                        </div>

                        <form action="{{ route('alumni-management.import.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label">Select CSV File</label>
                                <input type="file" name="csv_file" accept=".csv,.txt" required
                                    class="form-control @error('csv_file') is-invalid @enderror">
                                @error('csv_file')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('alumni-management.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-upload me-1"></i>Import
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
