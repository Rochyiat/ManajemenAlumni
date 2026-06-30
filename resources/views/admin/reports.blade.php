<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    📊 Pusat Laporan
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Generate, preview, filter, dan export laporan dari semua modul</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                Administrator
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- ── Quick Stats ── --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 flex items-center gap-4">
                    <div class="p-3 bg-blue-100 dark:bg-blue-900/40 rounded-lg text-2xl">🎓</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($stats['total_alumni'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Total Alumni</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 flex items-center gap-4">
                    <div class="p-3 bg-green-100 dark:bg-green-900/40 rounded-lg text-2xl">📋</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($stats['total_tracer_studies'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Tracer Study</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 flex items-center gap-4">
                    <div class="p-3 bg-yellow-100 dark:bg-yellow-900/40 rounded-lg text-2xl">🏆</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($stats['total_achievements'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Prestasi</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 flex items-center gap-4">
                    <div class="p-3 bg-purple-100 dark:bg-purple-900/40 rounded-lg text-2xl">📄</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($stats['total_legalization_requests'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Legalisir</p>
                    </div>
                </div>
            </div>

            {{-- ── Executive Summary CTA ── --}}
            <a href="{{ route('admin.reports.executive') }}"
               class="block bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-xl shadow-sm p-6 transition-all duration-200 group">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="text-4xl">📈</div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Ringkasan Eksekutif</h3>
                            <p class="text-indigo-200 text-sm mt-0.5">Gambaran menyeluruh semua modul dalam satu laporan — Tracer Study, Legalisir, Prestasi, Karir, dan Berita</p>
                        </div>
                    </div>
                    <svg class="w-6 h-6 text-white opacity-70 group-hover:opacity-100 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>

            {{-- ── Report Cards ── --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Laporan Per Modul</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    @php
                    $reports = [
                        ['type' => 'alumni',        'icon' => '🎓', 'title' => 'Laporan Alumni',       'module' => '4', 'color' => 'blue',   'desc' => 'Data alumni lengkap: NIS, NISN, jurusan, tahun lulus, kontak.'],
                        ['type' => 'tracer',        'icon' => '📋', 'title' => 'Tracer Study',          'module' => '5', 'color' => 'green',  'desc' => 'Status ketenagakerjaan, universitas, perusahaan, dan karir.'],
                        ['type' => 'legalization',  'icon' => '📄', 'title' => 'Legalisir Dokumen',     'module' => '9', 'color' => 'yellow', 'desc' => 'Permintaan legalisir, status, dan riwayat pemrosesan.'],
                        ['type' => 'achievement',   'icon' => '🏆', 'title' => 'Prestasi Alumni',       'module' => '8', 'color' => 'red',    'desc' => 'Prestasi berdasarkan jenis, tingkat, organisasi, dan tahun.'],
                        ['type' => 'career',        'icon' => '💼', 'title' => 'Portal Karir',          'module' => '6', 'color' => 'indigo', 'desc' => 'Lowongan kerja, industri, tipe pekerjaan, dan status.'],
                        ['type' => 'news',          'icon' => '📰', 'title' => 'Berita & Artikel',      'module' => '7', 'color' => 'gray',   'desc' => 'Berita berdasarkan kategori, status, penulis, dan tanggal.'],
                    ];
                    $colorMap = [
                        'blue'   => 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800',
                        'green'  => 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800',
                        'yellow' => 'bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200 dark:border-yellow-800',
                        'red'    => 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800',
                        'indigo' => 'bg-indigo-50 dark:bg-indigo-900/20 border-indigo-200 dark:border-indigo-800',
                        'gray'   => 'bg-gray-50 dark:bg-gray-700/30 border-gray-200 dark:border-gray-700',
                    ];
                    @endphp

                    @foreach($reports as $r)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow duration-200">
                        <div class="p-5">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <span class="text-3xl">{{ $r['icon'] }}</span>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 dark:text-gray-100 text-sm">{{ $r['title'] }}</h4>
                                        <span class="text-xs text-gray-400 dark:text-gray-500">Module {{ $r['module'] }}</span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4 leading-relaxed">{{ $r['desc'] }}</p>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.reports.preview', $r['type']) }}"
                                   class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Preview
                                </a>
                                <a href="{{ url('/export/' . $r['type'] . '/csv') }}"
                                   class="inline-flex items-center justify-center px-2.5 py-2 bg-green-100 dark:bg-green-900/40 hover:bg-green-200 dark:hover:bg-green-900/60 text-green-700 dark:text-green-300 text-xs font-medium rounded-lg transition-colors"
                                   title="Export CSV">
                                    CSV
                                </a>
                                <a href="{{ url('/export/' . $r['type'] . '/pdf') }}"
                                   class="inline-flex items-center justify-center px-2.5 py-2 bg-red-100 dark:bg-red-900/40 hover:bg-red-200 dark:hover:bg-red-900/60 text-red-700 dark:text-red-300 text-xs font-medium rounded-lg transition-colors"
                                   title="Export PDF">
                                    PDF
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
