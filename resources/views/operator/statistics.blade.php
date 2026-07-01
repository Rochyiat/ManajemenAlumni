<x-app-layout>
    <x-slot name="pageTitle">Statistics Dashboard</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-graph-up me-2 text-primary"></i>{{ __('Statistics Dashboard') }}
        </h5>
    </div>

    <x-stats.filter-panel :departments="$departments" :graduationYears="$graduationYears" :filters="$filters" />

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Total Alumni" :value="$statistics['summary']['total_alumni']" icon="🎓" color="blue" />
        </div>
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Tracer Studies" :value="$statistics['summary']['total_tracer_studies']" icon="📋" color="green" :subtitle="$statistics['summary']['tracer_response_rate'].'% response rate'" />
        </div>
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Legalization Requests" :value="$statistics['summary']['total_legalization_requests']" icon="📄" color="purple" :subtitle="$statistics['summary']['pending_legalization'].' pending'" />
        </div>
        <div class="col-6 col-md-3">
            <x-stats.stat-card title="Achievements" :value="$statistics['summary']['total_achievements']" icon="🏆" color="yellow" />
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

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <x-stats.chart-card title="Legalization by Status" id="legalizationStatusChart" type="doughnut" />
        </div>
        <div class="col-lg-6">
            <x-stats.chart-card title="Legalization Requests per Month" id="legalizationMonthlyChart" type="line" />
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <x-stats.chart-card title="Achievements by Type" id="achievementTypeChart" type="doughnut" />
        </div>
        <div class="col-lg-6">
            <x-stats.chart-card title="Jobs by Industry" id="jobIndustryChart" />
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
                    labels: @json($statistics['alumni_by_year']['labels']),
                    datasets: [{ label: 'Alumni', data: @json($statistics['alumni_by_year']['data']), backgroundColor: 'rgba(59, 130, 246, 0.5)', borderColor: 'rgba(59, 130, 246, 1)', borderWidth: 1 }]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
            });

            new Chart(document.getElementById('employmentChart'), {
                type: 'doughnut',
                data: {
                    labels: @json(array_keys($statistics['tracer_employment'])),
                    datasets: [{ data: @json(array_values($statistics['tracer_employment'])), backgroundColor: colors }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });

            new Chart(document.getElementById('legalizationStatusChart'), {
                type: 'doughnut',
                data: {
                    labels: @json(array_keys($statistics['legalization_by_status'])),
                    datasets: [{ data: @json(array_values($statistics['legalization_by_status'])), backgroundColor: colors }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });

            new Chart(document.getElementById('legalizationMonthlyChart'), {
                type: 'line',
                data: {
                    labels: @json(array_keys($statistics['legalization_monthly'])),
                    datasets: [{ label: 'Requests', data: @json(array_values($statistics['legalization_monthly'])), borderColor: 'rgba(139, 92, 246, 1)', backgroundColor: 'rgba(139, 92, 246, 0.1)', fill: true, tension: 0.4 }]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
            });

            new Chart(document.getElementById('achievementTypeChart'), {
                type: 'doughnut',
                data: {
                    labels: @json(array_keys($statistics['achievement_by_type'])),
                    datasets: [{ data: @json(array_values($statistics['achievement_by_type'])), backgroundColor: colors }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });

            new Chart(document.getElementById('jobIndustryChart'), {
                type: 'bar',
                data: {
                    labels: @json(array_keys($statistics['career_by_industry'])),
                    datasets: [{ label: 'Jobs', data: @json(array_values($statistics['career_by_industry'])), backgroundColor: colors.slice(0, @json(count($statistics['career_by_industry']))), borderWidth: 1 }]
                },
                options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', scales: { x: { beginAtZero: true } } }
            });
        });
    </script>
    @endpush
</x-app-layout>
