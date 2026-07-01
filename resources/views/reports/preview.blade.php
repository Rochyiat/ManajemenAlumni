<x-app-layout>
    <x-slot name="pageTitle">{{ $preview['title'] }}</x-slot>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <nav class="small text-muted mb-1" style="font-size:.8rem;">
                <a href="{{ $backRoute }}" class="text-primary text-decoration-none">Laporan</a>
                <span class="mx-1">/</span>
                <span class="text-dark">{{ $preview['title'] }}</span>
            </nav>
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>{{ $preview['title'] }}
            </h5>
        </div>
        <div class="d-flex align-items-center gap-2 no-print">
            <a href="{{ $backRoute }}"
               class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            @if($canExport)
            <a href="{{ url('/export/'.$type.'/csv') }}?{{ http_build_query($filters) }}"
               class="btn btn-outline-success btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-filetype-csv"></i> CSV
            </a>
            <a href="{{ url('/export/'.$type.'/pdf') }}?{{ http_build_query($filters) }}"
               class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-filetype-pdf"></i> PDF
            </a>
            @endif
            <button onclick="window.print()"
                    class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 no-print">
                <i class="bi bi-printer"></i> Cetak
            </button>
        </div>
    </div>

    <div class="row g-4">
        {{-- FILTER SIDEBAR --}}
        <aside class="col-lg-3 no-print">
            <div class="card border-0 shadow-sm sticky-top" style="border-radius:12px;top:1rem;">
                <div class="card-header bg-light border-0 py-2">
                    <h6 class="mb-0 fw-semibold small"><i class="bi bi-funnel me-1"></i>Filter</h6>
                </div>
                <div class="card-body p-3">
                    <form method="GET" action="{{ request()->url() }}">
                        @if(in_array($type, ['alumni','career','news']))
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Cari</label>
                            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                                   placeholder="Kata kunci..." class="form-control form-control-sm">
                        </div>
                        @endif

                        @if(in_array($type, ['alumni','tracer','legalization','achievement']))
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tahun Lulus</label>
                            <select name="graduation_year" class="form-select form-select-sm">
                                <option value="">— Semua —</option>
                                @foreach($graduationYears as $gy)
                                    <option value="{{ $gy->id }}" {{ ($filters['graduation_year'] ?? '') == $gy->id ? 'selected' : '' }}>{{ $gy->year }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        @if(in_array($type, ['alumni','tracer','achievement']))
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Jurusan</label>
                            <select name="department" class="form-select form-select-sm">
                                <option value="">— Semua —</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ ($filters['department'] ?? '') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        @if($type === 'tracer')
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">— Semua —</option>
                                <option value="bekerja"       {{ ($filters['status'] ?? '') === 'bekerja'       ? 'selected' : '' }}>Bekerja</option>
                                <option value="kuliah"        {{ ($filters['status'] ?? '') === 'kuliah'        ? 'selected' : '' }}>Kuliah</option>
                                <option value="wirausaha"     {{ ($filters['status'] ?? '') === 'wirausaha'     ? 'selected' : '' }}>Wirausaha</option>
                                <option value="belum_bekerja" {{ ($filters['status'] ?? '') === 'belum_bekerja' ? 'selected' : '' }}>Belum Bekerja</option>
                            </select>
                        </div>
                        @endif

                        @if($type === 'legalization')
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">— Semua —</option>
                                <option value="submitted"            {{ ($filters['status'] ?? '') === 'submitted'            ? 'selected' : '' }}>Diajukan</option>
                                <option value="document_verification" {{ ($filters['status'] ?? '') === 'document_verification' ? 'selected' : '' }}>Verifikasi</option>
                                <option value="processing"           {{ ($filters['status'] ?? '') === 'processing'           ? 'selected' : '' }}>Diproses</option>
                                <option value="ready_for_pickup"     {{ ($filters['status'] ?? '') === 'ready_for_pickup'     ? 'selected' : '' }}>Siap Diambil</option>
                                <option value="completed"            {{ ($filters['status'] ?? '') === 'completed'            ? 'selected' : '' }}>Selesai</option>
                                <option value="rejected"             {{ ($filters['status'] ?? '') === 'rejected'             ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Jenis Dokumen</label>
                            <select name="document_type" class="form-select form-select-sm">
                                <option value="">— Semua —</option>
                                <option value="ijazah"   {{ ($filters['document_type'] ?? '') === 'ijazah'   ? 'selected' : '' }}>Ijazah</option>
                                <option value="transkrip" {{ ($filters['document_type'] ?? '') === 'transkrip' ? 'selected' : '' }}>Transkrip</option>
                                <option value="sktl"     {{ ($filters['document_type'] ?? '') === 'sktl'     ? 'selected' : '' }}>SKTL</option>
                            </select>
                        </div>
                        @endif

                        @if($type === 'achievement')
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tahun Prestasi</label>
                            <input type="number" name="year" value="{{ $filters['year'] ?? '' }}"
                                   placeholder="{{ date('Y') }}" min="2000" max="{{ date('Y') }}" class="form-control form-control-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Jenis</label>
                            <select name="achievement_type" class="form-select form-select-sm">
                                <option value="">— Semua —</option>
                                <option value="academic"     {{ ($filters['achievement_type'] ?? '') === 'academic'     ? 'selected' : '' }}>Akademik</option>
                                <option value="non_academic" {{ ($filters['achievement_type'] ?? '') === 'non_academic' ? 'selected' : '' }}>Non-Akademik</option>
                                <option value="sports"       {{ ($filters['achievement_type'] ?? '') === 'sports'       ? 'selected' : '' }}>Olahraga</option>
                                <option value="arts"         {{ ($filters['achievement_type'] ?? '') === 'arts'         ? 'selected' : '' }}>Seni</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tingkat</label>
                            <select name="achievement_level" class="form-select form-select-sm">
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
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">— Semua —</option>
                                <option value="draft"     {{ ($filters['status'] ?? '') === 'draft'     ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ ($filters['status'] ?? '') === 'published' ? 'selected' : '' }}>Aktif</option>
                                <option value="closed"    {{ ($filters['status'] ?? '') === 'closed'    ? 'selected' : '' }}>Ditutup</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tipe Pekerjaan</label>
                            <select name="employment_type" class="form-select form-select-sm">
                                <option value="">— Semua —</option>
                                <option value="full_time"  {{ ($filters['employment_type'] ?? '') === 'full_time'  ? 'selected' : '' }}>Full-time</option>
                                <option value="part_time"  {{ ($filters['employment_type'] ?? '') === 'part_time'  ? 'selected' : '' }}>Part-time</option>
                                <option value="contract"   {{ ($filters['employment_type'] ?? '') === 'contract'   ? 'selected' : '' }}>Kontrak</option>
                                <option value="internship" {{ ($filters['employment_type'] ?? '') === 'internship' ? 'selected' : '' }}>Magang</option>
                            </select>
                        </div>
                        @endif

                        @if($type === 'news')
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kategori</label>
                            <select name="category" class="form-select form-select-sm">
                                <option value="">— Semua —</option>
                                <option value="announcement" {{ ($filters['category'] ?? '') === 'announcement' ? 'selected' : '' }}>Pengumuman</option>
                                <option value="achievement"  {{ ($filters['category'] ?? '') === 'achievement'  ? 'selected' : '' }}>Prestasi</option>
                                <option value="event"        {{ ($filters['category'] ?? '') === 'event'        ? 'selected' : '' }}>Acara</option>
                                <option value="article"      {{ ($filters['category'] ?? '') === 'article'      ? 'selected' : '' }}>Artikel</option>
                                <option value="other"        {{ ($filters['category'] ?? '') === 'other'        ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">— Semua —</option>
                                <option value="draft"     {{ ($filters['status'] ?? '') === 'draft'     ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ ($filters['status'] ?? '') === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                                <option value="archived"  {{ ($filters['status'] ?? '') === 'archived'  ? 'selected' : '' }}>Diarsipkan</option>
                            </select>
                        </div>
                        @endif

                        @if(in_array($type, ['legalization','tracer']))
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tgl Pengajuan Dari</label>
                            <input type="date" name="submitted_from" value="{{ $filters['submitted_from'] ?? '' }}" class="form-control form-control-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tgl Pengajuan Sampai</label>
                            <input type="date" name="submitted_to" value="{{ $filters['submitted_to'] ?? '' }}" class="form-control form-control-sm">
                        </div>
                        @endif

                        @if(in_array($type, ['career','news']))
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tgl Publikasi Dari</label>
                            <input type="date" name="published_from" value="{{ $filters['published_from'] ?? '' }}" class="form-control form-control-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tgl Publikasi Sampai</label>
                            <input type="date" name="published_to" value="{{ $filters['published_to'] ?? '' }}" class="form-control form-control-sm">
                        </div>
                        @endif

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-funnel me-1"></i> Terapkan Filter
                            </button>
                            <a href="{{ request()->url() }}" class="btn btn-light btn-sm">
                                <i class="bi bi-x-lg me-1"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="col-lg-9">
            {{-- Summary Bar --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body p-4">
                    <div class="row g-2">
                        <div class="col-6 col-md-3">
                            <div class="text-center p-2 rounded-3" style="background:rgba(99,102,241,0.08);">
                                <div class="fw-bold fs-5" style="color:#6366f1;">{{ number_format($preview['recordCount']) }}</div>
                                <div class="small text-muted">Total Record</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-center p-2 bg-light rounded-3">
                                <div class="small fw-semibold text-truncate">{{ $preview['generatedBy'] }}</div>
                                <div class="small text-muted">Digenerate Oleh</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-center p-2 bg-light rounded-3">
                                <div class="small fw-semibold">{{ $preview['generatedAt'] }}</div>
                                <div class="small text-muted">Waktu</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-center p-2 rounded-3 {{ count(array_filter($filters ?? [])) > 0 ? '' : 'bg-light' }}"
                                 style="{{ count(array_filter($filters ?? [])) > 0 ? 'background:rgba(245,158,11,0.08);' : '' }}">
                                <div class="small fw-semibold {{ count(array_filter($filters ?? [])) > 0 ? 'text-warning' : 'text-muted' }}">
                                    {{ count(array_filter($filters ?? [])) > 0 ? count(array_filter($filters ?? [])) . ' aktif' : 'Tidak ada' }}
                                </div>
                                <div class="small text-muted">Filter</div>
                            </div>
                        </div>
                    </div>
                    @if(!empty($preview['summary']))
                    <div class="mt-3 pt-3 border-top">
                        <div class="row g-2">
                            @foreach($preview['summary'] as $key => $value)
                            <div class="col-4 col-md-2">
                                <div class="text-center p-2 rounded-3" style="background:rgba(13,110,253,0.08);">
                                    <div class="fw-bold fs-6 text-primary">{{ $value }}</div>
                                    <div class="small text-muted">{{ $key }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Active Filters Tags --}}
            @if(count(array_filter($filters ?? [])) > 0)
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="small text-muted">Filter aktif:</span>
                @foreach(array_filter($filters ?? []) as $key => $value)
                <span class="badge bg-light text-dark border fw-normal d-inline-flex align-items-center gap-1">
                    {{ ucfirst(str_replace('_', ' ', $key)) }}: {{ $value }}
                </span>
                @endforeach
            </div>
            @endif

            {{-- Data Table --}}
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-header bg-transparent border-bottom py-2 d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-semibold small">Data {{ $preview['title'] }}</h6>
                    <span class="small text-muted">{{ number_format($preview['recordCount']) }} record</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" style="font-size:.82rem;">
                        <thead class="table-light">
                            <tr>
                                @foreach($preview['headers'] as $header)
                                <th class="text-nowrap">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($preview['rows'] as $row)
                            <tr>
                                @foreach($row as $i => $cell)
                                <td class="{{ $i === 0 ? 'text-center text-muted' : '' }}">{{ $cell }}</td>
                                @endforeach
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ count($preview['headers']) }}" class="text-center py-5">
                                    <div class="text-muted">📭</div>
                                    <p class="small text-muted mb-0 mt-2">Tidak ada data untuk filter yang dipilih.</p>
                                    <a href="{{ request()->url() }}" class="btn btn-outline-secondary btn-sm mt-2">Reset Filter</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($preview['recordCount'] > 0)
                <div class="card-footer bg-transparent border-top text-end small text-muted py-2">
                    Menampilkan {{ number_format($preview['recordCount']) }} record
                </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        @media print {
            .no-print { display: none !important; }
            aside { display: none !important; }
            .row > .col-lg-9 { width: 100% !important; }
            .card { border: 1px solid #dee2e6 !important; border-radius: 4px !important; box-shadow: none !important; }
            table { font-size: 10px !important; }
            thead { background: #1e3a8a !important; -webkit-print-color-adjust: exact; }
            thead th { color: white !important; }
            @page { margin: 1.5cm; }
        }
    </style>
</x-app-layout>
