<x-app-layout>
    <x-slot name="pageTitle">Permohonan Legalisir</x-slot>

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-file-earmark-check-fill me-2 text-primary"></i>Permohonan Legalisir Saya
            </h5>
            <a href="{{ route('my-legalizations.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Permohonan Baru
            </a>
        </div>
    </x-slot>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4"
             style="border-radius:10px; font-size:.85rem;" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4"
             style="border-radius:10px; font-size:.85rem;" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- ═══════════════════════════
         STATUS SUMMARY PILLS
    ═══════════════════════════ --}}
    @php
        $col = $requests->getCollection();
        $summaryItems = [
            ['label' => 'Total',          'value' => $requests->total(),                                                              'color' => 'primary'],
            ['label' => 'Draft',          'value' => $col->where('status.value', 'draft')->count(),                                   'color' => 'secondary'],
            ['label' => 'Diproses',       'value' => $col->whereIn('status.value', ['submitted','document_verification','verified','processing'])->count(), 'color' => 'info'],
            ['label' => 'Selesai',        'value' => $col->where('status.value', 'completed')->count(),                               'color' => 'success'],
            ['label' => 'Perlu Revisi',   'value' => $col->where('status.value', 'needs_revision')->count(),                          'color' => 'warning'],
            ['label' => 'Ditolak',        'value' => $col->where('status.value', 'rejected')->count(),                                'color' => 'danger'],
        ];
    @endphp
    <div class="d-flex flex-wrap gap-2 mb-4">
        @foreach($summaryItems as $s)
            <span class="badge bg-light text-dark border px-3 py-2"
                  style="font-size:.8rem; border-radius:20px;">
                {{ $s['label'] }}
                <span class="ms-1 fw-bold">{{ $s['value'] }}</span>
            </span>
        @endforeach
    </div>

    {{-- ═══════════════════════════
         FILTER CARD
    ═══════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('my-legalizations.index') }}">
                <div class="row g-3 align-items-end">

                    {{-- Search --}}
                    <div class="col-12 col-md-5 col-lg-5">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-search me-1"></i>Cari Permohonan
                        </label>
                        <input type="text" name="search"
                               class="form-control form-control-sm"
                               placeholder="Nomor permohonan, nomor dokumen…"
                               value="{{ request('search') }}">
                    </div>

                    {{-- Status --}}
                    <div class="col-12 col-md-4 col-lg-4">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-funnel me-1"></i>Status
                        </label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="draft"                  {{ request('status') === 'draft'                  ? 'selected' : '' }}>Draft</option>
                            <option value="submitted"              {{ request('status') === 'submitted'              ? 'selected' : '' }}>Submitted</option>
                            <option value="document_verification"  {{ request('status') === 'document_verification'  ? 'selected' : '' }}>Verifikasi Dokumen</option>
                            <option value="needs_revision"         {{ request('status') === 'needs_revision'         ? 'selected' : '' }}>Perlu Revisi</option>
                            <option value="processing"             {{ request('status') === 'processing'             ? 'selected' : '' }}>Diproses</option>
                            <option value="ready_for_pickup"       {{ request('status') === 'ready_for_pickup'       ? 'selected' : '' }}>Siap Diambil</option>
                            <option value="completed"              {{ request('status') === 'completed'              ? 'selected' : '' }}>Selesai</option>
                            <option value="rejected"               {{ request('status') === 'rejected'               ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="col-12 col-md-3 col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="bi bi-funnel me-1"></i>Filter
                        </button>
                        @if(request()->hasAny(['search', 'status']))
                            <a href="{{ route('my-legalizations.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                                <i class="bi bi-x-lg me-1"></i>Reset
                            </a>
                        @endif
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- ═══════════════════════════
         RESULTS COUNT
    ═══════════════════════════ --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <p class="mb-0 text-muted small">
            @if($requests->total() > 0)
                Menampilkan <strong>{{ $requests->firstItem() }}–{{ $requests->lastItem() }}</strong>
                dari <strong>{{ $requests->total() }}</strong> permohonan
                @if(request()->hasAny(['search','status']))
                    <span class="ms-1 text-primary">(filter aktif)</span>
                @endif
            @else
                Tidak ada permohonan ditemukan
            @endif
        </p>
        <a href="{{ route('my-legalizations.create') }}"
           class="btn btn-primary btn-sm d-none d-md-inline-flex">
            <i class="bi bi-plus-lg me-1"></i>Permohonan Baru
        </a>
    </div>

    {{-- ═══════════════════════════
         TABLE CARD
    ═══════════════════════════ --}}
    <div class="card border-0 shadow-sm" style="border-radius:12px; overflow:hidden;">

        @if($requests->isEmpty())
            {{-- Empty state --}}
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-x text-muted d-block mb-3"
                   style="font-size:3.5rem; opacity:.25;"></i>
                <h6 class="fw-semibold mb-1">
                    @if(request()->hasAny(['search','status']))
                        Tidak Ada Hasil Ditemukan
                    @else
                        Belum Ada Permohonan
                    @endif
                </h6>
                <p class="text-muted small mb-3">
                    @if(request()->hasAny(['search','status']))
                        Tidak ada permohonan yang cocok. Coba ubah kata kunci atau reset filter.
                    @else
                        Mulai dengan membuat permohonan legalisir dokumen pertama Anda.
                    @endif
                </p>
                @if(request()->hasAny(['search','status']))
                    <a href="{{ route('my-legalizations.index') }}"
                       class="btn btn-outline-secondary btn-sm me-2">
                        <i class="bi bi-x-lg me-1"></i>Reset Filter
                    </a>
                @endif
                <a href="{{ route('my-legalizations.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Buat Permohonan
                </a>
            </div>

        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:.875rem;">
                    <thead style="background:#f8fafc; border-bottom:2px solid #e2e8f0;">
                        <tr>
                            <th class="px-4 py-3 text-muted fw-semibold"
                                style="width:48px; font-size:.72rem; text-transform:uppercase; letter-spacing:.05em;">#</th>
                            <th class="px-3 py-3 text-muted fw-semibold"
                                style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em;">No. Permohonan</th>
                            <th class="px-3 py-3 text-muted fw-semibold"
                                style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em;">Jenis Dokumen</th>
                            <th class="px-3 py-3 text-muted fw-semibold text-center"
                                style="width:80px; font-size:.72rem; text-transform:uppercase; letter-spacing:.05em;">Kopi</th>
                            <th class="px-3 py-3 text-muted fw-semibold"
                                style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em;">Status</th>
                            <th class="px-3 py-3 text-muted fw-semibold"
                                style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em;">Tanggal</th>
                            <th class="px-3 py-3 text-muted fw-semibold text-center"
                                style="width:130px; font-size:.72rem; text-transform:uppercase; letter-spacing:.05em;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $index => $item)
                        @php
                            // Bootstrap badge for status
                            $statusBadge = match($item->status->value) {
                                'draft'                 => ['secondary', 'bi-pencil',            'Draft'],
                                'submitted'             => ['info',      'bi-send',              'Submitted'],
                                'document_verification' => ['warning',   'bi-search',            'Verifikasi Dokumen'],
                                'verified'              => ['primary',   'bi-check-circle',      'Terverifikasi'],
                                'needs_revision'        => ['warning',   'bi-exclamation-triangle','Perlu Revisi'],
                                'rejected'              => ['danger',    'bi-x-circle',          'Ditolak'],
                                'processing'            => ['primary',   'bi-gear',              'Diproses'],
                                'ready_for_pickup'      => ['success',   'bi-bag-check',         'Siap Diambil'],
                                'completed'             => ['success',   'bi-check-all',         'Selesai'],
                                'archived'              => ['dark',      'bi-archive',           'Diarsipkan'],
                                default                 => ['secondary', 'bi-question-circle',   $item->status_label],
                            };

                            // Bootstrap badge for document type
                            $typeBadge = match($item->document_type->value) {
                                'diploma'             => 'primary',
                                'academic_transcript' => 'success',
                                'certificate'         => 'info',
                                'other'               => 'secondary',
                                default               => 'secondary',
                            };
                        @endphp
                        <tr>
                            {{-- Row number --}}
                            <td class="px-4 text-muted small">
                                {{ ($requests->currentPage() - 1) * $requests->perPage() + $index + 1 }}
                            </td>

                            {{-- Request number --}}
                            <td class="px-3">
                                <a href="{{ route('my-legalizations.show', $item) }}"
                                   class="fw-semibold text-primary text-decoration-none"
                                   title="{{ $item->request_number }}">
                                    {{ $item->request_number }}
                                </a>
                                @if($item->purpose)
                                    <br>
                                    <span class="text-muted small text-truncate d-inline-block"
                                          style="max-width:180px;" title="{{ $item->purpose }}">
                                        {{ $item->purpose }}
                                    </span>
                                @endif
                            </td>

                            {{-- Document type --}}
                            <td class="px-3">
                                <span class="badge bg-light text-dark border fw-normal"
                                      style="font-size:.75rem;">
                                    {{ $item->type_label }}
                                </span>
                            </td>

                            {{-- Copies --}}
                            <td class="px-3 text-center fw-semibold small">
                                {{ $item->copies }}
                            </td>

                            {{-- Status --}}
                            <td class="px-3">
                                <span class="badge bg-light text-dark border fw-normal"
                                      style="font-size:.75rem;">
                                    <i class="bi {{ $statusBadge[1] }} me-1"></i>{{ $statusBadge[2] }}
                                </span>
                                @if($item->status->value === 'needs_revision' && $item->verification_notes)
                                    <br>
                                    <small class="text-warning" style="font-size:.7rem; cursor:pointer;"
                                           data-bs-toggle="tooltip" title="{{ $item->verification_notes }}">
                                        <i class="bi bi-chat-left-text me-1"></i>Lihat catatan
                                    </small>
                                @endif
                            </td>

                            {{-- Date --}}
                            <td class="px-3 text-muted small text-nowrap">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $item->created_at->format('d M Y') }}
                                @if($item->submitted_at)
                                    <br>
                                    <span style="font-size:.7rem;">
                                        <i class="bi bi-send me-1 text-info"></i>{{ $item->submitted_at->format('d M Y') }}
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-3 text-center text-nowrap">
                                <div class="d-inline-flex gap-1">

                                    {{-- View --}}
                                    <a href="{{ route('my-legalizations.show', $item) }}"
                                       class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                                       style="width:30px; height:30px; padding:0;"
                                       data-bs-toggle="tooltip" title="Lihat Detail"
                                       aria-label="Lihat detail {{ $item->request_number }}">
                                        <i class="bi bi-eye" style="font-size:.8rem;"></i>
                                    </a>

                                    {{-- Edit --}}
                                    @if($item->isEditable())
                                        <a href="{{ route('my-legalizations.edit', $item) }}"
                                           class="btn btn-sm btn-outline-warning d-flex align-items-center justify-content-center"
                                           style="width:30px; height:30px; padding:0;"
                                           data-bs-toggle="tooltip" title="Edit"
                                           aria-label="Edit {{ $item->request_number }}">
                                            <i class="bi bi-pencil" style="font-size:.8rem;"></i>
                                        </a>
                                    @endif

                                    {{-- Submit --}}
                                    @if($item->isSubmittable())
                                        <form action="{{ route('my-legalizations.submit', $item) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <span data-bs-toggle="tooltip" title="Submit untuk Ditinjau"
                                                  style="display:inline-flex;">
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-success d-flex align-items-center justify-content-center"
                                                        style="width:30px; height:30px; padding:0;"
                                                        aria-label="Submit {{ $item->request_number }}"
                                                        onclick="return confirm('Submit permohonan ini untuk ditinjau?')">
                                                    <i class="bi bi-send" style="font-size:.8rem;"></i>
                                                </button>
                                            </span>
                                        </form>
                                    @endif

                                    {{-- Delete (draft only) --}}
                                    @if($item->status->value === 'draft')
                                        <span data-bs-toggle="tooltip" title="Hapus"
                                              style="display:inline-flex;">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center"
                                                    style="width:30px; height:30px; padding:0;"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $item->id }}"
                                                    aria-label="Hapus {{ $item->request_number }}">
                                                <i class="bi bi-trash" style="font-size:.8rem;"></i>
                                            </button>
                                        </span>
                                    @endif

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($requests->hasPages())
                <div class="px-4 py-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <p class="text-muted small mb-0">
                        Halaman {{ $requests->currentPage() }} dari {{ $requests->lastPage() }}
                    </p>
                    <div>{{ $requests->withQueryString()->links() }}</div>
                </div>
            @endif
        @endif
    </div>

    {{-- ═══════════════════════════
         DELETE MODALS
    ═══════════════════════════ --}}
    @foreach($requests as $item)
        @if($item->status->value === 'draft')
        <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1"
             aria-labelledby="deleteLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:12px; border:none;">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-semibold text-danger"
                            id="deleteLabel{{ $item->id }}">
                            <i class="bi bi-exclamation-triangle me-2"></i>Hapus Permohonan
                        </h5>
                        <button type="button" class="btn-close"
                                data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body py-3">
                        <p class="small mb-0 text-break">
                            Apakah Anda yakin ingin menghapus permohonan
                            <strong>{{ $item->request_number }}</strong>?
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light btn-sm"
                                data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('my-legalizations.destroy', $item) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash me-1"></i>Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endif
    @endforeach

    @push('scripts')
    <script>
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            new bootstrap.Tooltip(el, { trigger: 'hover' });
        });
    </script>
    @endpush

</x-app-layout>
