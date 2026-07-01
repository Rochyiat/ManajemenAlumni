<x-app-layout>
    <x-slot name="pageTitle">Tracer Study Statistics</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-journal-text me-2 text-primary"></i>{{ __('Tracer Study Statistics') }}
        </h5>
        <a href="{{ route('tracer-study-admin.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i>{{ __('Back to List') }}
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4">{{ $summary['total_responses'] }}</div>
                    <span class="small text-muted">Total Responses</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-success">{{ $summary['by_status']['bekerja'] ?? 0 }}</div>
                    <span class="small text-muted">Working</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-primary">{{ $summary['by_status']['kuliah'] ?? 0 }}</div>
                    <span class="small text-muted">College</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-warning">{{ $summary['by_status']['wirausaha'] ?? 0 }}</div>
                    <span class="small text-muted">Entrepreneur</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">Status Distribution</h6>
                    <canvas id="statusChart" height="280"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">Responses by Graduation Year</h6>
                    <canvas id="yearChart" height="280"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">Salary Distribution (Working)</h6>
                    <canvas id="salaryChart" height="280"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">Job Related to Major</h6>
                    <canvas id="relatedChart" height="280"></canvas>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusLabels = @json($chartData['status_distribution']['labels']);
            const statusData = @json($chartData['status_distribution']['data']);
            const yearLabels = @json($chartData['responses_by_year']['labels']);
            const yearData = @json($chartData['responses_by_year']['data']);
            const salaryLabels = @json($chartData['salary_distribution']['labels']);
            const salaryData = @json($chartData['salary_distribution']['data']);
            const relatedLabels = @json($chartData['employer_related_to_major']['labels']);
            const relatedData = @json($chartData['employer_related_to_major']['data']);

            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: { labels: statusLabels, datasets: [{ data: statusData, backgroundColor: ['rgba(34, 197, 94, 0.8)', 'rgba(59, 130, 246, 0.8)', 'rgba(234, 179, 8, 0.8)', 'rgba(239, 68, 68, 0.8)'] }] },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }

            const yearCtx = document.getElementById('yearChart');
            if (yearCtx) {
                new Chart(yearCtx, {
                    type: 'bar',
                    data: { labels: yearLabels, datasets: [{ label: 'Responses', data: yearData, backgroundColor: 'rgba(99, 102, 241, 0.5)', borderColor: 'rgba(99, 102, 241, 1)', borderWidth: 1 }] },
                    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
                });
            }

            const salaryCtx = document.getElementById('salaryChart');
            if (salaryCtx) {
                new Chart(salaryCtx, {
                    type: 'bar',
                    data: { labels: salaryLabels, datasets: [{ label: 'Alumni', data: salaryData, backgroundColor: 'rgba(16, 185, 129, 0.5)', borderColor: 'rgba(16, 185, 129, 1)', borderWidth: 1 }] },
                    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
                });
            }

            const relatedCtx = document.getElementById('relatedChart');
            if (relatedCtx) {
                new Chart(relatedCtx, {
                    type: 'pie',
                    data: { labels: relatedLabels, datasets: [{ data: relatedData, backgroundColor: ['rgba(34, 197, 94, 0.8)', 'rgba(239, 68, 68, 0.8)'] }] },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
