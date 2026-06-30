<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <nav class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400 mb-1">
                    <a href="{{ $backRoute }}" class="hover:text-indigo-600">Laporan</a>
                    <span>/</span>
                    <span class="text-gray-700 dark:text-gray-200">{{ $preview['title'] }}</span>
                </nav>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ $preview['title'] }}
                </h2>
            </div>
            <div class="flex items-center gap-2 no-print">
                <a href="{{ $backRoute }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg hover:bg-gray-50 transition-colors">
                    ← Kembali
                </a>
                @if($canExport)
                <a href="{{ url('/export/'.$type.'/csv') }}?{{ http_build_query($filters) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-lg transition-colors">
                    ↓ CSV
                </a>
                <a href="{{ url('/export/'.$type.'/pdf') }}?{{ http_build_query($filters) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors">
                    ↓ PDF
                </a>
                @endif
                <button onclick="window.print()"
                        class="inline-flex items-center gap-1.5 px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors no-print">
                    🖨️ Cetak
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex gap-6">

                {{-- FILTER SIDEBAR --}}
                <aside class="w-64 flex-shrink-0 no-print">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden sticky top-4">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">🔍 Filter</h3>
                        </div>
                        <form method="GET" action="{{ request()->url() }}" class="p-4 space-y-4">

                            @if(in_array($type, ['alumni','career','news']))
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Cari</label>
                                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                                       placeholder="Kata kunci..."
                                       class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 focus:border-indigo-500 py-1.5">
                            </div>
                            @endif

                            @if(in_array($type, ['alumni','tracer','legalization','achievement']))
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tahun Lulus</label>
                                <select name="graduation_year"
                                        class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                                    <option value="">— Semua —</option>
                                    @foreach($graduationYears as $gy)
                                        <option value="{{ $gy->id }}" {{ ($filters['graduation_year'] ?? '') == $gy->id ? 'selected' : '' }}>{{ $gy->year }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            @if(in_array($type, ['alumni','tracer','achievement']))
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Jurusan</label>
                                <select name="department"
                                        class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                                    <option value="">— Semua —</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ ($filters['department'] ?? '') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            @if($type === 'tracer')
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Status</label>
                                <select name="status" class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                                    <option value="">— Semua —</option>
                                    <option value="bekerja"        {{ ($filters['status'] ?? '') === 'bekerja'        ? 'selected' : '' }}>Bekerja</option>
                                    <option value="kuliah"         {{ ($filters['status'] ?? '') === 'kuliah'         ? 'selected' : '' }}>Kuliah</option>
                                    <option value="wirausaha"      {{ ($filters['status'] ?? '') === 'wirausaha'      ? 'selected' : '' }}>Wirausaha</option>
                                    <option value="belum_bekerja"  {{ ($filters['status'] ?? '') === 'belum_bekerja'  ? 'selected' : '' }}>Belum Bekerja</option>
                                </select>
                            </div>
                            @endif

                            @if($type === 'legalization')
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Status</label>
                                <select name="status" class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                                    <option value="">— Semua —</option>
                                    <option value="submitted"            {{ ($filters['status'] ?? '') === 'submitted'            ? 'selected' : '' }}>Diajukan</option>
                                    <option value="document_verification" {{ ($filters['status'] ?? '') === 'document_verification' ? 'selected' : '' }}>Verifikasi</option>
                                    <option value="processing"           {{ ($filters['status'] ?? '') === 'processing'           ? 'selected' : '' }}>Diproses</option>
                                    <option value="ready_for_pickup"     {{ ($filters['status'] ?? '') === 'ready_for_pickup'     ? 'selected' : '' }}>Siap Diambil</option>
                                    <option value="completed"            {{ ($filters['status'] ?? '') === 'completed'            ? 'selected' : '' }}>Selesai</option>
                                    <option value="rejected"             {{ ($filters['status'] ?? '') === 'rejected'             ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Jenis Dokumen</label>
                                <select name="document_type" class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                                    <option value="">— Semua —</option>
                                    <option value="ijazah"   {{ ($filters['document_type'] ?? '') === 'ijazah'   ? 'selected' : '' }}>Ijazah</option>
                                    <option value="transkrip" {{ ($filters['document_type'] ?? '') === 'transkrip' ? 'selected' : '' }}>Transkrip</option>
                                    <option value="sktl"     {{ ($filters['document_type'] ?? '') === 'sktl'     ? 'selected' : '' }}>SKTL</option>
                                </select>
                            </div>
                            @endif

                            @if($type === 'achievement')
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tahun Prestasi</label>
                                <input type="number" name="year" value="{{ $filters['year'] ?? '' }}"
                                       placeholder="{{ date('Y') }}" min="2000" max="{{ date('Y') }}"
                                       class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Jenis</label>
                                <select name="achievement_type" class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                                    <option value="">— Semua —</option>
                                    <option value="academic"     {{ ($filters['achievement_type'] ?? '') === 'academic'     ? 'selected' : '' }}>Akademik</option>
                                    <option value="non_academic" {{ ($filters['achievement_type'] ?? '') === 'non_academic' ? 'selected' : '' }}>Non-Akademik</option>
                                    <option value="sports"       {{ ($filters['achievement_type'] ?? '') === 'sports'       ? 'selected' : '' }}>Olahraga</option>
                                    <option value="arts"         {{ ($filters['achievement_type'] ?? '') === 'arts'         ? 'selected' : '' }}>Seni</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tingkat</label>
                                <select name="achievement_level" class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                                    <option value="">— Semua —</option>
                                    <option value="school"        {{ ($filters['achievement_level'] ?? '') === 'school'        ? 'selected' : '' }}>Sekolah</option>
                                    <option value="district"      {{ ($filters['achievement_level'] ?? '') === 'district'      ? 'selected' : '' }}>Kab/Kota</option>
                                    <option value="provincial"    {{ ($filters['achievement_level'] ?? '') === 'provincial'    ? 'selected' : '' }}>Provinsi</option>
                                    <option value="national"      {{ ($filters['achievement_level'] ?? '') === 'national'      ? 'selected' : '' }}>Nasional</option>
                                    <option value="international" {{ ($filters['achievement_level'] ?? '') === 'international' ? 'selected' : '' }}>Internasional</option>
                                </select>
                            </div>
                            @endif

                            @if($type === 'career')
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Status</label>
                                <select name="status" class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                                    <option value="">— Semua —</option>
                                    <option value="draft"      {{ ($filters['status'] ?? '') === 'draft'      ? 'selected' : '' }}>Draft</option>
                                    <option value="published"  {{ ($filters['status'] ?? '') === 'published'  ? 'selected' : '' }}>Aktif</option>
                                    <option value="closed"     {{ ($filters['status'] ?? '') === 'closed'     ? 'selected' : '' }}>Ditutup</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tipe Pekerjaan</label>
                                <select name="employment_type" class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                                    <option value="">— Semua —</option>
                                    <option value="full_time"   {{ ($filters['employment_type'] ?? '') === 'full_time'   ? 'selected' : '' }}>Full-time</option>
                                    <option value="part_time"   {{ ($filters['employment_type'] ?? '') === 'part_time'   ? 'selected' : '' }}>Part-time</option>
                                    <option value="contract"    {{ ($filters['employment_type'] ?? '') === 'contract'    ? 'selected' : '' }}>Kontrak</option>
                                    <option value="internship"  {{ ($filters['employment_type'] ?? '') === 'internship'  ? 'selected' : '' }}>Magang</option>
                                </select>
                            </div>
                            @endif

                            @if($type === 'news')
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Kategori</label>
                                <select name="category" class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                                    <option value="">— Semua —</option>
                                    <option value="announcement" {{ ($filters['category'] ?? '') === 'announcement' ? 'selected' : '' }}>Pengumuman</option>
                                    <option value="achievement"  {{ ($filters['category'] ?? '') === 'achievement'  ? 'selected' : '' }}>Prestasi</option>
                                    <option value="event"        {{ ($filters['category'] ?? '') === 'event'        ? 'selected' : '' }}>Acara</option>
                                    <option value="article"      {{ ($filters['category'] ?? '') === 'article'      ? 'selected' : '' }}>Artikel</option>
                                    <option value="other"        {{ ($filters['category'] ?? '') === 'other'        ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Status</label>
                                <select name="status" class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                                    <option value="">— Semua —</option>
                                    <option value="draft"      {{ ($filters['status'] ?? '') === 'draft'      ? 'selected' : '' }}>Draft</option>
                                    <option value="published"  {{ ($filters['status'] ?? '') === 'published'  ? 'selected' : '' }}>Dipublikasikan</option>
                                    <option value="archived"   {{ ($filters['status'] ?? '') === 'archived'   ? 'selected' : '' }}>Diarsipkan</option>
                                </select>
                            </div>
                            @endif

                            @if(in_array($type, ['legalization','tracer']))
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tgl Pengajuan Dari</label>
                                <input type="date" name="submitted_from" value="{{ $filters['submitted_from'] ?? '' }}"
                                       class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tgl Pengajuan Sampai</label>
                                <input type="date" name="submitted_to" value="{{ $filters['submitted_to'] ?? '' }}"
                                       class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                            </div>
                            @endif

                            @if(in_array($type, ['career','news']))
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tgl Publikasi Dari</label>
                                <input type="date" name="published_from" value="{{ $filters['published_from'] ?? '' }}"
                                       class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tgl Publikasi Sampai</label>
                                <input type="date" name="published_to" value="{{ $filters['published_to'] ?? '' }}"
                                       class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-indigo-500 py-1.5">
                            </div>
                            @endif

                            <div class="pt-1 space-y-2">
                                <button type="submit"
                                        class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">
                                    Terapkan Filter
                                </button>
                                <a href="{{ request()->url() }}"
                                   class="block w-full py-2 text-center bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg transition-colors">
                                    Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </aside>

                {{-- MAIN CONTENT --}}
                <div class="flex-1 min-w-0 space-y-4">

                    {{-- Summary Bar --}}
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-4">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <div class="text-center p-3 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg">
                                <p class="text-xl font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($preview['recordCount']) }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Total Record</p>
                            </div>
                            <div class="text-center p-3 bg-gray-50 dark:bg-gray-700/40 rounded-lg">
                                <p class="text-xs font-semibold text-gray-700 dark:text-gray-300 truncate">{{ $preview['generatedBy'] }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Digenerate Oleh</p>
                            </div>
                            <div class="text-center p-3 bg-gray-50 dark:bg-gray-700/40 rounded-lg">
                                <p class="text-xs font-semibold text-gray-700 dark:text-gray-300">{{ $preview['generatedAt'] }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Waktu</p>
                            </div>
                            <div class="text-center p-3 {{ count(array_filter($filters ?? [])) > 0 ? 'bg-amber-50 dark:bg-amber-900/20' : 'bg-gray-50 dark:bg-gray-700/40' }} rounded-lg">
                                <p class="text-xs font-semibold {{ count(array_filter($filters ?? [])) > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-700 dark:text-gray-300' }}">
                                    {{ count(array_filter($filters ?? [])) > 0 ? count(array_filter($filters ?? [])) . ' aktif' : 'Tidak ada' }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Filter</p>
                            </div>
                        </div>

                        @if(!empty($preview['summary']))
                        <div class="mt-3 pt-3 border-t border-gray-100 dark:border-gray-700 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2">
                            @foreach($preview['summary'] as $key => $value)
                            <div class="text-center p-2 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                <p class="text-base font-bold text-blue-700 dark:text-blue-300">{{ $value }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 leading-tight mt-0.5" style="font-size:0.65rem;">{{ $key }}</p>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    {{-- Active Filters Tags --}}
                    @if(count(array_filter($filters ?? [])) > 0)
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Filter aktif:</span>
                        @foreach(array_filter($filters ?? []) as $key => $value)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-xs rounded-full">
                            {{ ucfirst(str_replace('_', ' ', $key)) }}: {{ $value }}
                        </span>
                        @endforeach
                    </div>
                    @endif

                    {{-- Data Table --}}
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Data {{ $preview['title'] }}</h3>
                            <span class="text-xs text-gray-400 dark:text-gray-500">{{ number_format($preview['recordCount']) }} record</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                                <thead class="bg-gray-50 dark:bg-gray-700/50">
                                    <tr>
                                        @foreach($preview['headers'] as $header)
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">
                                            {{ $header }}
                                        </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-100 dark:divide-gray-700">
                                    @forelse($preview['rows'] as $row)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                        @foreach($row as $i => $cell)
                                        <td class="px-4 py-2.5 text-xs text-gray-700 dark:text-gray-300 {{ $i === 0 ? 'text-center text-gray-400 w-10 font-medium' : '' }}">
                                            {{ $cell }}
                                        </td>
                                        @endforeach
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="{{ count($preview['headers']) }}" class="px-4 py-12 text-center">
                                            <div class="text-4xl mb-2">📭</div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada data untuk filter yang dipilih.</p>
                                            <a href="{{ request()->url() }}"
                                               class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg transition-colors">
                                                Reset Filter
                                            </a>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($preview['recordCount'] > 0)
                        <div class="px-4 py-2 bg-gray-50 dark:bg-gray-700/30 border-t border-gray-100 dark:border-gray-700 text-right text-xs text-gray-400 dark:text-gray-500">
                            Menampilkan {{ number_format($preview['recordCount']) }} record
                        </div>
                        @endif
                    </div>

                </div>{{-- end main --}}
            </div>{{-- end flex --}}
        </div>
    </div>

    <style>
        @media print {
            .no-print { display: none !important; }
            aside { display: none !important; }
            .flex { display: block !important; }
            .min-w-0 { width: 100% !important; }
            .bg-white { background: white !important; }
            .rounded-xl { border-radius: 0 !important; }
            .shadow-sm { box-shadow: none !important; }
            thead { background: #1e3a8a !important; -webkit-print-color-adjust: exact; }
            thead th { color: white !important; }
            @page { margin: 1.5cm; }
        }
    </style>
</x-app-layout>
