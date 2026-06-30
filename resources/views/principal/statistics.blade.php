<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Executive Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <x-stats.stat-card title="Total Alumni" :value="$kpis['total_alumni']" icon="🎓" color="blue" />
                <x-stats.stat-card title="Employment Rate" :value="$kpis['employment_rate'].'%'" icon="💼" color="green" />
                <x-stats.stat-card title="Higher Education Rate" :value="$kpis['higher_education_rate'].'%'" icon="📚" color="indigo" />
                <x-stats.stat-card title="Entrepreneurship Rate" :value="$kpis['entrepreneurship_rate'].'%'" icon="🚀" color="yellow" />
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <x-stats.stat-card title="Active Alumni" :value="$kpis['active_alumni']" icon="✅" color="green" />
                <x-stats.stat-card title="Legalization Requests" :value="$kpis['total_legalization_requests']" icon="📄" color="purple" />
                <x-stats.stat-card title="Achievements" :value="$kpis['total_achievements']" icon="🏆" color="yellow" />
                <x-stats.stat-card title="Job Vacancies" :value="$kpis['total_job_vacancies']" icon="💼" color="pink" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <x-stats.chart-card title="Alumni by Graduation Year" id="alumniByYearChart" />
                <x-stats.chart-card title="Employment Status Distribution" id="employmentChart" type="doughnut" />
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="{{ asset('build/assets/chart.js') }}"></script>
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
