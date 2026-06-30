<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    📁 Laporan Saya
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Export data pribadi Anda — hanya data milik Anda sendiri</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">
                Alumni
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- ── Profile Banner ── --}}
            @if($alumni)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                <div class="flex items-center gap-4">
                    @if($alumni->profile_photo_url)
                        <img src="{{ $alumni->profile_photo_url }}" alt="{{ $alumni->full_name }}"
                             class="w-14 h-14 rounded-full object-cover border-2 border-gray-200 dark:border-gray-600">
                    @else
                        <div class="w-14 h-14 rounded-full bg-indigo-600 flex items-center justify-center text-white text-xl font-bold">
                            {{ substr($alumni->full_name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-gray-100 text-lg">{{ $alumni->full_name }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $alumni->department?->name ?? '-' }}
                            @if($alumni->graduationYear)
                                &middot; Angkatan {{ $alumni->graduationYear->year }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl p-4 flex items-start gap-3">
                <span class="text-amber-500 text-lg mt-0.5">⚠️</span>
                <div>
                    <p class="text-sm font-medium text-amber-800 dark:text-amber-200">Profil alumni belum lengkap</p>
                    <p class="text-xs text-amber-600 dark:text-amber-300 mt-1">Silakan lengkapi profil Anda terlebih dahulu agar dapat mengakses laporan.</p>
                    <a href="{{ route('alumni-profile.edit') }}"
                       class="mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium rounded-lg transition-colors">
                        Lengkapi Profil
                    </a>
                </div>
            </div>
            @endif

            {{-- ── Mini Stats ── --}}
            <div class="grid grid-cols-3 gap-3">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold {{ ($stats['has_tracer'] ?? false) ? 'text-green-600' : 'text-gray-400' }}">
                        {{ ($stats['has_tracer'] ?? false) ? '✓' : '—' }}
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Tracer Study</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ $stats['achievement_count'] ?? 0 }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Prestasi</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $stats['legalization_count'] ?? 0 }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Legalisir</p>
                </div>
            </div>

            {{-- ── Export Cards ── --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Export Data Pribadi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- Profile --}}
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        <div class="flex items-start gap-3 mb-3">
                            <span class="text-3xl">👤</span>
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-gray-100 text-sm">Profil Saya</h4>
                                <p class="text-xs text-gray-400 dark:text-gray-500">Data pribadi dan informasi alumni</p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Download profil lengkap Anda dalam format CSV yang dapat dibuka di Excel.</p>
                        @if($alumni)
                            <a href="{{ url('/my-export/profile') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Download CSV
                            </a>
                        @else
                            <span class="text-xs text-gray-400 italic">Lengkapi profil terlebih dahulu</span>
                        @endif
                    </div>

                    {{-- Tracer Study --}}
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        <div class="flex items-start gap-3 mb-3">
                            <span class="text-3xl">📋</span>
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-gray-100 text-sm">Tracer Study Saya</h4>
                                <p class="text-xs text-gray-400 dark:text-gray-500">Status karir dan pendidikan</p>
                            </div>
                        </div>
                        @if($stats['has_tracer'] ?? false)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Download data tracer study terbaru Anda dalam format CSV.</p>
                            <a href="{{ url('/my-export/tracer') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Download CSV
                            </a>
                        @else
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Anda belum mengisi tracer study. Isi sekarang agar data Anda tercatat.</p>
                            <a href="{{ route('tracer-study.create') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">
                                ✍️ Isi Tracer Study
                            </a>
                        @endif
                    </div>

                    {{-- Achievements --}}
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        <div class="flex items-start gap-3 mb-3">
                            <span class="text-3xl">🏆</span>
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-gray-100 text-sm">Prestasi Saya</h4>
                                <p class="text-xs text-gray-400 dark:text-gray-500">{{ $stats['achievement_count'] ?? 0 }} prestasi tercatat</p>
                            </div>
                        </div>
                        @if(($stats['achievement_count'] ?? 0) > 0)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Download daftar {{ $stats['achievement_count'] }} prestasi Anda dalam format CSV.</p>
                            <a href="{{ url('/my-export/achievements') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Download CSV
                            </a>
                        @else
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Anda belum memiliki prestasi yang tercatat.</p>
                            <a href="{{ route('my-achievements.create') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">
                                ➕ Tambah Prestasi
                            </a>
                        @endif
                    </div>

                    {{-- Legalization --}}
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        <div class="flex items-start gap-3 mb-3">
                            <span class="text-3xl">📄</span>
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-gray-100 text-sm">Riwayat Legalisir</h4>
                                <p class="text-xs text-gray-400 dark:text-gray-500">{{ $stats['legalization_count'] ?? 0 }} permintaan</p>
                            </div>
                        </div>
                        @if(($stats['legalization_count'] ?? 0) > 0)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Download riwayat {{ $stats['legalization_count'] }} permintaan legalisir Anda dalam format CSV.</p>
                            <a href="{{ url('/my-export/legalization') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Download CSV
                            </a>
                        @else
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Anda belum memiliki permintaan legalisir.</p>
                            <a href="{{ route('my-legalizations.create') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">
                                📋 Ajukan Legalisir
                            </a>
                        @endif
                    </div>

                </div>
            </div>

            {{-- Privacy Note --}}
            <div class="bg-gray-50 dark:bg-gray-700/30 border border-gray-200 dark:border-gray-600 rounded-xl p-4 flex items-start gap-3">
                <span class="text-gray-400 text-lg mt-0.5">🔒</span>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    Data yang ditampilkan adalah milik Anda sendiri. Sistem tidak mengizinkan akses ke data alumni lain.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
