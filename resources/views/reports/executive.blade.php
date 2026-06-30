<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <nav class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400 mb-1">
                    @if(auth()->user()->hasRole('Administrator'))
                        <a href="{{ route('admin.reports.index') }}" class="hover:text-indigo-600">Laporan</a>
                    @else
                        <a href="{{ route('principal.reports.index') }}" class="hover:text-indigo-600">Laporan</a>
                    @endif
                    <span>/</span>
                    <span class="text-gray-700 dark:text-gray-200">Ringkasan Eksekutif</span>
                </nav>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    📈 Ringkasan Eksekutif
                </h2>
            </div>
            <div class="flex items-center gap-2 no-print">
                @if(auth()->user()->hasRole('Administrator'))
                    <a href="{{ route('admin.reports.index') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg hover:bg-gray-50 transition-colors">
                        ← Kembali
                    </a>
                @else
                    <a href="{{ route('principal.reports.index') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg hover:bg-gray-50 transition-colors">
                        ← Kembali
                    </a>
                @endif
                <button onclick="window.print()"
                        class="inline-flex items-center gap-1.5 px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">
                    🖨️ Cetak
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Print-only header --}}
            <div class="hidden print-show text-center border-b-2 border-indigo-700 pb-4 mb-6">
                <h1 class="text-2xl font-bold text-indigo-800">SMKN 7 Pontianak</h1>
                <h2 class="text-lg text-gray-700 mt-1">Ringkasan Eksekutif — Sistem Informasi Manajemen Alumni</h2>
                <p class="text-sm text-gray-500 mt-1">Digenerate: {{ now()->format('d M Y, H:i') }} | Oleh: {{ auth()->user()->name }}</p>
            </div>

            {{-- Top KPIs --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border-l-4 border-blue-500 p-5">
                    <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($stats['total_alumni'] ?? 0) }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium">Total Alumni</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border-l-4 border-green-500 p-5">
                    <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ number_format($stats['total_tracer_studies'] ?? 0) }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium">Responden Tracer</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border-l-4 border-yellow-500 p-5">
                    <p class="text-3xl font-bold text-yellow-600 dark:text-yellow-400">{{ number_format($stats['total_achievements'] ?? 0) }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium">Total Prestasi</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border-l-4 border-purple-500 p-5">
                    <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">
                        {{ isset($stats['tracer_response_rate']) ? number_format($stats['tracer_response_rate'], 1).'%' : '0%' }}
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium">Tingkat Respons</p>
                </div>
            </div>

            {{-- Tracer Study --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-3 bg-green-600 flex items-center gap-2">
                    <span class="text-xl">📋</span>
                    <h3 class="text-sm font-bold text-white">Tracer Study — Status Alumni</h3>
                </div>
                <div class="p-5 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                    @foreach($tracerSummary as $key => $value)
                    <div class="text-center p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                        <p class="text-xl font-bold text-green-700 dark:text-green-300">{{ $value }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 leading-tight">{{ $key }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Legalization + Achievement --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-3 bg-indigo-600 flex items-center gap-2">
                        <span class="text-xl">📄</span>
                        <h3 class="text-sm font-bold text-white">Legalisir Dokumen</h3>
                    </div>
                    <div class="p-5 grid grid-cols-2 gap-3">
                        @foreach($legalizationSummary as $key => $value)
                        <div class="p-3 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg">
                            <p class="text-xl font-bold text-indigo-700 dark:text-indigo-300">{{ $value }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $key }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-3 bg-yellow-600 flex items-center gap-2">
                        <span class="text-xl">🏆</span>
                        <h3 class="text-sm font-bold text-white">Prestasi Alumni</h3>
                    </div>
                    <div class="p-5 grid grid-cols-2 gap-3">
                        @foreach($achievementSummary as $key => $value)
                        <div class="p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                            <p class="text-xl font-bold text-yellow-700 dark:text-yellow-300">{{ $value }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $key }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Career + News --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-3 bg-blue-600 flex items-center gap-2">
                        <span class="text-xl">💼</span>
                        <h3 class="text-sm font-bold text-white">Portal Karir</h3>
                    </div>
                    <div class="p-5 grid grid-cols-2 gap-3">
                        @foreach($careerSummary as $key => $value)
                        <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                            <p class="text-xl font-bold text-blue-700 dark:text-blue-300">{{ $value }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $key }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-3 bg-purple-600 flex items-center gap-2">
                        <span class="text-xl">📰</span>
                        <h3 class="text-sm font-bold text-white">Berita & Artikel</h3>
                    </div>
                    <div class="p-5 grid grid-cols-2 gap-3">
                        @foreach($newsSummary as $key => $value)
                        <div class="p-3 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                            <p class="text-xl font-bold text-purple-700 dark:text-purple-300">{{ $value }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $key }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Additional Stats --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">📌 Data Tambahan</h3>
                </div>
                <div class="p-5 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                    @php
                    $extras = [
                        ['label' => 'Lowongan Kerja', 'value' => $stats['total_job_vacancies'] ?? 0, 'color' => 'text-blue-600'],
                        ['label' => 'Berita Aktif',    'value' => $stats['total_published_news'] ?? 0, 'color' => 'text-purple-600'],
                        ['label' => 'Prestasi Publik', 'value' => $stats['published_achievements'] ?? 0, 'color' => 'text-yellow-600'],
                        ['label' => 'Legalisir Pending','value' => $stats['pending_legalization'] ?? 0, 'color' => 'text-red-600'],
                        ['label' => 'Jurusan',          'value' => $stats['total_departments'] ?? 0, 'color' => 'text-indigo-600'],
                        ['label' => 'Tahun Lulus',      'value' => $stats['total_graduation_years'] ?? 0, 'color' => 'text-gray-600'],
                    ];
                    @endphp
                    @foreach($extras as $e)
                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-700/30 rounded-lg">
                        <p class="text-xl font-bold {{ $e['color'] }} dark:opacity-80">{{ $e['value'] }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $e['label'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Footer note --}}
            <p class="text-right text-xs text-gray-400 dark:text-gray-500 no-print">
                Digenerate: {{ now()->format('d M Y, H:i') }} &middot; Oleh: {{ auth()->user()->name }}
            </p>

        </div>
    </div>

    <style>
        .print-show { display: none; }
        @media print {
            .no-print { display: none !important; }
            .print-show { display: block !important; }
            .bg-white { background: white !important; }
            .rounded-xl { border-radius: 4px !important; }
            .shadow-sm { box-shadow: none !important; }
            .bg-green-600, .bg-indigo-600, .bg-yellow-600, .bg-blue-600, .bg-purple-600 {
                -webkit-print-color-adjust: exact; print-color-adjust: exact;
            }
            @page { margin: 1.5cm; }
        }
    </style>
</x-app-layout>
