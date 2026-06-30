<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    📊 Pusat Laporan Eksekutif
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Ringkasan dan laporan eksekutif untuk pengambilan keputusan</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-900 text-white dark:bg-gray-100 dark:text-gray-900">
                Kepala Sekolah
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- ── Quick KPI Cards ── --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 flex items-center gap-4">
                    <div class="p-3 bg-blue-100 dark:bg-blue-900/40 rounded-lg text-2xl">🎓</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($stats['total_alumni'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Total Alumni</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 flex items-center gap-4">
                    <div class="p-3 bg-green-100 dark:bg-green-900/40 rounded-lg text-2xl">📊</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ isset($stats['tracer_response_rate']) ? number_format($stats['tracer_response_rate'], 1) . '%' : '0%' }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Respons Tracer</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 flex items-center gap-4">
                    <div class="p-3 bg-yellow-100 dark:bg-yellow-900/40 rounded-lg text-2xl">🏆</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($stats['total_achievements'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Total Prestasi</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 flex items-center gap-4">
                    <div class="p-3 bg-indigo-100 dark:bg-indigo-900/40 rounded-lg text-2xl">📅</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($stats['total_graduation_years'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Tahun Lulus</p>
                    </div>
                </div>
            </div>

            {{-- ── Executive Summary CTA ── --}}
            <a href="{{ route('principal.reports.executive') }}"
               class="block bg-gradient-to-r from-gray-800 to-gray-900 hover:from-gray-900 hover:to-black rounded-xl shadow-sm p-6 transition-all duration-200 group">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="text-4xl">📈</div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Ringkasan Eksekutif</h3>
                            <p class="text-gray-300 text-sm mt-0.5">Gambaran menyeluruh semua modul: Tracer Study, Legalisir, Prestasi, Karir, dan Berita</p>
                        </div>
                    </div>
                    <svg class="w-6 h-6 text-white opacity-70 group-hover:opacity-100 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>

            {{-- ── Report Cards (view only, no export buttons for Principal) ── --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Laporan Detail</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    @php
                    $reports = [
                        ['type' => 'tracer',       'icon' => '📋', 'title' => 'Tracer Study',         'module' => '5', 'desc' => 'Status ketenagakerjaan, universitas, perusahaan, dan karir alumni.'],
                        ['type' => 'achievement',  'icon' => '🏆', 'title' => 'Prestasi Alumni',      'module' => '8', 'desc' => 'Prestasi berdasarkan jenis, tingkat, organisasi, dan tahun.'],
                        ['type' => 'legalization', 'icon' => '📄', 'title' => 'Legalisir Dokumen',    'module' => '9', 'desc' => 'Ringkasan permintaan legalisir dan status pemrosesan.'],
                        ['type' => 'alumni',       'icon' => '🎓', 'title' => 'Data Alumni',          'module' => '4', 'desc' => 'Daftar alumni lengkap berdasarkan jurusan dan tahun lulus.'],
                        ['type' => 'career',       'icon' => '💼', 'title' => 'Portal Karir',         'module' => '6', 'desc' => 'Lowongan kerja, industri, dan tipe pekerjaan yang tersedia.'],
                        ['type' => 'news',         'icon' => '📰', 'title' => 'Berita & Artikel',     'module' => '7', 'desc' => 'Berita terpublikasikan berdasarkan kategori dan tanggal.'],
                    ];
                    @endphp

                    @foreach($reports as $r)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow duration-200">
                        <div class="p-5">
                            <div class="flex items-start gap-3 mb-3">
                                <span class="text-3xl">{{ $r['icon'] }}</span>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-gray-100 text-sm">{{ $r['title'] }}</h4>
                                    <span class="text-xs text-gray-400 dark:text-gray-500">Module {{ $r['module'] }}</span>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4 leading-relaxed">{{ $r['desc'] }}</p>
                            <div class="flex gap-2">
                                <a href="{{ route('principal.reports.preview', $r['type']) }}"
                                   class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-gray-800 dark:bg-gray-700 hover:bg-gray-900 dark:hover:bg-gray-600 text-white text-xs font-medium rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Preview & Cetak
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

            {{-- Note --}}
            <div class="bg-gray-50 dark:bg-gray-700/30 border border-gray-200 dark:border-gray-600 rounded-xl p-4 flex items-start gap-3">
                <span class="text-gray-400 text-lg mt-0.5">ℹ️</span>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    Sebagai Kepala Sekolah, Anda dapat melihat dan mencetak laporan. Untuk ekspor CSV/PDF, silakan hubungi Administrator.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
