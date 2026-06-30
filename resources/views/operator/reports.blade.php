<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    📊 Pusat Laporan
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Generate, preview, filter, dan export laporan operasional</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                Operator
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
                    <div class="p-3 bg-orange-100 dark:bg-orange-900/40 rounded-lg text-2xl">⏳</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($stats['pending_legalization'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Legalisir Pending</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 flex items-center gap-4">
                    <div class="p-3 bg-yellow-100 dark:bg-yellow-900/40 rounded-lg text-2xl">🏆</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($stats['total_achievements'] ?? 0) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Prestasi</p>
                    </div>
                </div>
            </div>

            {{-- Info Note --}}
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-4 flex items-start gap-3">
                <span class="text-blue-500 text-lg mt-0.5">ℹ️</span>
                <p class="text-sm text-blue-700 dark:text-blue-300">
                    Sebagai Operator, Anda dapat mengakses semua laporan operasional dan mengekspor data CSV/PDF.
                    Laporan Ringkasan Eksekutif hanya tersedia untuk Administrator dan Kepala Sekolah.
                </p>
            </div>

            {{-- ── Report Cards ── --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Laporan Operasional</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    @php
                    $reports = [
                        ['type' => 'alumni',        'icon' => '🎓', 'title' => 'Laporan Alumni',       'module' => '4', 'desc' => 'Data alumni lengkap: NIS, NISN, jurusan, tahun lulus, kontak.'],
                        ['type' => 'tracer',        'icon' => '📋', 'title' => 'Tracer Study',          'module' => '5', 'desc' => 'Status ketenagakerjaan, universitas, perusahaan, dan karir.'],
                        ['type' => 'legalization',  'icon' => '📄', 'title' => 'Legalisir Dokumen',     'module' => '9', 'desc' => 'Permintaan legalisir, status, dan riwayat pemrosesan.'],
                        ['type' => 'achievement',   'icon' => '🏆', 'title' => 'Prestasi Alumni',       'module' => '8', 'desc' => 'Prestasi berdasarkan jenis, tingkat, organisasi, dan tahun.'],
                        ['type' => 'career',        'icon' => '💼', 'title' => 'Portal Karir',          'module' => '6', 'desc' => 'Lowongan kerja, industri, tipe pekerjaan, dan status.'],
                        ['type' => 'news',          'icon' => '📰', 'title' => 'Berita & Artikel',      'module' => '7', 'desc' => 'Berita berdasarkan kategori, status, penulis, dan tanggal.'],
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
                                <a href="{{ route('operator.reports.preview', $r['type']) }}"
                                   class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Preview
                                </a>
                                <a href="{{ url('/export/' . $r['type'] . '/csv') }}"
                                   class="inline-flex items-center justify-center px-2.5 py-2 bg-green-100 dark:bg-green-900/40 hover:bg-green-200 text-green-700 dark:text-green-300 text-xs font-medium rounded-lg transition-colors"
                                   title="Export CSV">CSV</a>
                                <a href="{{ url('/export/' . $r['type'] . '/pdf') }}"
                                   class="inline-flex items-center justify-center px-2.5 py-2 bg-red-100 dark:bg-red-900/40 hover:bg-red-200 text-red-700 dark:text-red-300 text-xs font-medium rounded-lg transition-colors"
                                   title="Export PDF">PDF</a>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
