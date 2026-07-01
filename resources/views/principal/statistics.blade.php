<x-app-layout>
    <x-slot name="pageTitle">Executive Dashboard</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-graph-up me-2 text-primary"></i>{{ __('Executive Dashboard') }}
        </h5>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Total Alumni" :value="$kpis['total_alumni']" icon="🎓" color="blue" />
        </div>
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Employment Rate" :value="$kpis['employment_rate'].'%'" icon="💼" color="green" />
        </div>
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Higher Education Rate" :value="$kpis['higher_education_rate'].'%'" icon="📚" color="indigo" />
        </div>
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Entrepreneurship Rate" :value="$kpis['entrepreneurship_rate'].'%'" icon="🚀" color="yellow" />
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Active Alumni" :value="$kpis['active_alumni']" icon="✅" color="green" />
        </div>
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Legalization Requests" :value="$kpis['total_legalization_requests']" icon="📄" color="purple" />
        </div>
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Achievements" :value="$kpis['total_achievements']" icon="🏆" color="yellow" />
        </div>
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Job Vacancies" :value="$kpis['total_job_vacancies']" icon="💼" color="pink" />
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <x-stats.chart-card title="Alumni by Graduation Year" id="alumniByYearChart" />
        </div>
        <div class="col-lg-6">
            <x-stats.chart-card title="Employment Status Distribution" id="employmentChart" type="doughnut" />
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const colors = ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#06B6D4', '#84CC16'];

            new Chart(document.getElementById('alumniByYearChart'), {
                type: 'bar',
                data: {
                    labels: @json($charts['alumni_by_year']['labels']),
                    datasets: [{ label: 'Alumni', data: @json($charts['alumni_by_year']['data']), backgroundColor: 'rgba(59, 130, 246, 0.5)', borderColor: 'rgba(59, 130, 246, 1)', borderWidth: 1 }]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
            });

            new Chart(document.getElementById('employmentChart'), {
                type: 'doughnut',
                data: {
                    labels: @json(array_keys($charts['employment_distribution'])),
                    datasets: [{ data: @json(array_values($charts['employment_distribution'])), backgroundColor: colors }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        });
    </script>
    @endpush
</x-app-layout>
