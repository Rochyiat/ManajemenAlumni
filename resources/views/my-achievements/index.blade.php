<x-app-layout>
    <x-slot name="pageTitle">Prestasi Saya</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-trophy-fill me-2 text-warning"></i>Prestasi Saya
        </h5>
        <a href="{{ route('my-achievements.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-plus-lg"></i>Submit Prestasi
        </a>
    </div>

    <div class="py-4">

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px; font-size:.85rem;" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px; font-size:.85rem;" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- ═══════════════════════════
         STATUS SUMMARY PILLS
    ═══════════════════════════ --}}
    @php
        $statusSummary = [
            ['label' => 'Total',         'value' => $achievements->total(),                                                   'color' => 'primary'],
            ['label' => 'Draft',         'value' => $achievements->getCollection()->where('status.value', 'draft')->count(),          'color' => 'secondary'],
            ['label' => 'Submitted',     'value' => $achievements->getCollection()->whereIn('status.value', ['submitted','under_review'])->count(), 'color' => 'info'],
            ['label' => 'Approved',      'value' => $achievements->getCollection()->where('status.value', 'approved')->count(),       'color' => 'success'],
            ['label' => 'Needs Revision','value' => $achievements->getCollection()->where('status.value', 'needs_revision')->count(), 'color' => 'warning'],
            ['label' => 'Rejected',      'value' => $achievements->getCollection()->where('status.value', 'rejected')->count(),       'color' => 'danger'],
        ];
    @endphp
    <div class="d-flex flex-wrap gap-2 mb-4">
        @foreach($statusSummary as $s)
            <span class="badge bg-{{ $s['color'] }} bg-opacity-10 text-{{ $s['color'] }} border border-{{ $s['color'] }} border-opacity-25 px-3 py-2" style="font-size:.8rem; border-radius:20px;">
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
            <form method="GET" action="{{ route('my-achievements.index') }}">
                <div class="row g-3 align-items-end">

                    {{-- Search --}}
                    <div class="col-12 col-md-5 col-lg-5">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-search me-1"></i>Cari Prestasi
                        </label>
                        <input type="text" name="search"
                               class="form-control form-control-sm"
                               placeholder="Judul, organisasi…"
                               value="{{ request('search') }}">
                    </div>

                    {{-- Status --}}
                    <div class="col-12 col-md-4 col-lg-4">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-funnel me-1"></i>Status
                        </label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="draft"          {{ request('status') === 'draft'          ? 'selected' : '' }}>Draft</option>
                            <option value="submitted"      {{ request('status') === 'submitted'      ? 'selected' : '' }}>Submitted</option>
                            <option value="under_review"   {{ request('status') === 'under_review'   ? 'selected' : '' }}>Under Review</option>
                            <option value="needs_revision" {{ request('status') === 'needs_revision' ? 'selected' : '' }}>Needs Revision</option>
                            <option value="approved"       {{ request('status') === 'approved'       ? 'selected' : '' }}>Approved</option>
                            <option value="rejected"       {{ request('status') === 'rejected'       ? 'selected' : '' }}>Rejected</option>
                            <option value="archived"       {{ request('status') === 'archived'       ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="col-12 col-md-3 col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="bi bi-funnel me-1"></i>Filter
                        </button>
                        @if(request()->hasAny(['search', 'status']))
                            <a href="{{ route('my-achievements.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                                <i class="bi bi-x-lg me-1"></i>Reset
                            </a>
                        @endif
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- ═══════════════════════════
         RESULTS HEADER
    ═══════════════════════════ --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <p class="mb-0 text-muted small">
            @if($achievements->total() > 0)
                Menampilkan <strong>{{ $achievements->firstItem() }}–{{ $achievements->lastItem() }}</strong>
                dari <strong>{{ $achievements->total() }}</strong> prestasi
                @if(request()->hasAny(['search','status']))
                    <span class="ms-1 text-primary">(filter aktif)</span>
                @endif
            @else
                Tidak ada prestasi ditemukan
            @endif
        </p>
        <a href="{{ route('my-achievements.create') }}" class="btn btn-primary btn-sm d-none d-md-inline-flex">
            <i class="bi bi-plus-lg me-1"></i>Submit Prestasi
        </a>
    </div>

    {{-- ═══════════════════════════
         TABLE CARD
    ═══════════════════════════ --}}
    <div class="card border-0 shadow-sm" style="border-radius:12px; overflow:hidden;">
        @if($achievements->isEmpty())
            {{-- Empty state --}}
            <div class="card-body text-center py-5">
                <i class="bi bi-trophy text-muted d-block mb-3" style="font-size:3.5rem; opacity:.25;"></i>
                <h6 class="fw-semibold mb-1">
                    @if(request()->hasAny(['search','status']))
                        Tidak Ada Hasil Ditemukan
                    @else
                        Belum Ada Prestasi
                    @endif
                </h6>
                <p class="text-muted small mb-3">
                    @if(request()->hasAny(['search','status']))
                        Tidak ada prestasi yang cocok dengan filter Anda. Coba ubah kata kunci atau reset filter.
                    @else
                        Mulai dengan mengirimkan prestasi pertama Anda untuk ditinjau oleh tim.
                    @endif
                </p>
                @if(request()->hasAny(['search','status']))
                    <a href="{{ route('my-achievements.index') }}" class="btn btn-outline-secondary btn-sm me-2">
                        <i class="bi bi-x-lg me-1"></i>Reset Filter
                    </a>
                @endif
                <a href="{{ route('my-achievements.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Submit Prestasi
                </a>
            </div>
        @else
            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:.875rem;">
                    <thead style="background:#f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <tr>
                            <th class="px-4 py-3 text-muted fw-semibold" style="width:48px; font-size:.75rem; text-transform:uppercase; letter-spacing:.05em;">#</th>
                            <th class="px-3 py-3 text-muted fw-semibold" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em;">Judul Prestasi</th>
                            <th class="px-3 py-3 text-muted fw-semibold" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em;">Tipe</th>
                            <th class="px-3 py-3 text-muted fw-semibold" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em;">Level</th>
                            <th class="px-3 py-3 text-muted fw-semibold" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em;">Tanggal</th>
                            <th class="px-3 py-3 text-muted fw-semibold" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em;">Status</th>
                            <th class="px-3 py-3 text-muted fw-semibold text-center" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; width:130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($achievements as $index => $item)
                        @php
                            // Badge mapping for status
                            $statusBadge = match($item->status->value) {
                                'draft'          => ['secondary', 'bi-pencil',              'Draft'],
                                'submitted'      => ['info',      'bi-send',                'Submitted'],
                                'under_review'   => ['primary',   'bi-eye',                 'Under Review'],
                                'needs_revision' => ['warning',   'bi-exclamation-triangle','Needs Revision'],
                                'approved'       => ['success',   'bi-check-circle',        'Approved'],
                                'rejected'       => ['danger',    'bi-x-circle',            'Rejected'],
                                'archived'       => ['dark',      'bi-archive',             'Archived'],
                                default          => ['secondary', 'bi-question-circle',     $item->status_label],
                            };

                            // Badge mapping for type
                            $typeBadge = match($item->achievement_type->value) {
                                'academic'          => 'primary',
                                'professional'      => 'info',
                                'competition'       => 'danger',
                                'entrepreneurship'  => 'success',
                                'research'          => 'secondary',
                                'innovation'        => 'warning',
                                'community_service' => 'success',
                                'sports'            => 'warning',
                                'arts'              => 'danger',
                                default             => 'secondary',
                            };

                            // Badge mapping for level
                            $levelBadge = match($item->achievement_level->value) {
                                'school'        => 'secondary',
                                'district'      => 'info',
                                'city'          => 'primary',
                                'provincial'    => 'warning',
                                'national'      => 'danger',
                                'international' => 'dark',
                                default         => 'secondary',
                            };
                        @endphp
                        <tr>
                            {{-- Row number --}}
                            <td class="px-4 text-muted small">
                                {{ ($achievements->currentPage() - 1) * $achievements->perPage() + $index + 1 }}
                            </td>

                            {{-- Title --}}
                            <td class="px-3" style="max-width:240px;">
                                <a href="{{ route('my-achievements.show', $item) }}"
                                   class="fw-semibold text-dark text-decoration-none d-block text-truncate"
                                   title="{{ $item->title }}">
                                    {{ $item->title }}
                                </a>
                                @if($item->organization)
                                    <span class="text-muted small">
                                        <i class="bi bi-building me-1"></i>{{ $item->organization }}
                                    </span>
                                @endif
                            </td>

                            {{-- Type --}}
                            <td class="px-3">
                                <span class="badge bg-{{ $typeBadge }} bg-opacity-10 text-{{ $typeBadge }}" style="font-size:.75rem;">
                                    {{ $item->type_label }}
                                </span>
                            </td>

                            {{-- Level --}}
                            <td class="px-3">
                                <span class="badge bg-{{ $levelBadge }} bg-opacity-10 text-{{ $levelBadge }}" style="font-size:.75rem;">
                                    {{ $item->level_label }}
                                </span>
                            </td>

                            {{-- Date --}}
                            <td class="px-3 text-muted small text-nowrap">
                                @if($item->achievement_date)
                                    <i class="bi bi-calendar3 me-1"></i>{{ $item->achievement_date->format('d M Y') }}
                                @elseif($item->year)
                                    <i class="bi bi-calendar3 me-1"></i>{{ $item->year }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-3">
                                <span class="badge bg-{{ $statusBadge[0] }} bg-opacity-10 text-{{ $statusBadge[0] }}"
                                      style="font-size:.75rem;">
                                    <i class="bi {{ $statusBadge[1] }} me-1"></i>{{ $statusBadge[2] }}
                                </span>
                                {{-- Show review note hint for needs_revision --}}
                                @if($item->status->value === 'needs_revision' && $item->review_notes)
                                    <br>
                                    <small class="text-warning" data-bs-toggle="tooltip"
                                           title="{{ $item->review_notes }}" style="font-size:.7rem; cursor:pointer;">
                                        <i class="bi bi-chat-left-text me-1"></i>Lihat catatan
                                    </small>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-3 text-center text-nowrap">
                                <div class="d-inline-flex gap-1">

                                    {{-- View --}}
                                    <a href="{{ route('my-achievements.show', $item) }}"
                                       class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                                       style="width:30px; height:30px; padding:0;"
                                       data-bs-toggle="tooltip" title="Lihat Detail"
                                       aria-label="Lihat detail {{ $item->title }}">
                                        <i class="bi bi-eye" style="font-size:.8rem;"></i>
                                    </a>

                                    {{-- Edit --}}
                                    @if($item->isEditable())
                                        <a href="{{ route('my-achievements.edit', $item) }}"
                                           class="btn btn-sm btn-outline-warning d-flex align-items-center justify-content-center"
                                           style="width:30px; height:30px; padding:0;"
                                           data-bs-toggle="tooltip" title="Edit"
                                           aria-label="Edit {{ $item->title }}">
                                            <i class="bi bi-pencil" style="font-size:.8rem;"></i>
                                        </a>
                                    @endif

                                    {{-- Submit --}}
                                    @if($item->isSubmittable())
                                        {{-- Hidden form — submitted programmatically by the modal --}}
                                        <form id="submitForm-{{ $item->id }}"
                                              action="{{ route('my-achievements.submit', $item) }}"
                                              method="POST"
                                              class="d-none">
                                            @csrf
                                        </form>

                                        {{-- Trigger button (opens shared modal) --}}
                                        <span data-bs-toggle="tooltip" title="Submit untuk Ditinjau" style="display:inline-flex;">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-success d-flex align-items-center justify-content-center btn-submit-trigger"
                                                    style="width:30px; height:30px; padding:0;"
                                                    data-achievement-id="{{ $item->id }}"
                                                    data-achievement-title="{{ e($item->title) }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#submitAchievementModal"
                                                    aria-label="Submit {{ $item->title }}">
                                                <i class="bi bi-send" style="font-size:.8rem;"></i>
                                            </button>
                                        </span>
                                    @endif

                                    {{-- Delete (draft only) --}}
                                    @if($item->status->value === 'draft')
                                        {{-- Tooltip on wrapper span; modal trigger on button --}}
                                        <span data-bs-toggle="tooltip" title="Hapus" style="display:inline-flex;">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center"
                                                    style="width:30px; height:30px; padding:0;"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $item->id }}"
                                                    aria-label="Hapus {{ $item->title }}">
                                                <i class="bi bi-trash" style="font-size:.8rem;"></i>
                                            </button>
                                        </span>
                                    @endif

                                </div>
                            </td>
                        </tr>

                        {{-- Delete Confirmation Modal (outside <tr> flow, in a separate pass) --}}
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($achievements->hasPages())
                <div class="px-4 py-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <p class="text-muted small mb-0">
                        Halaman {{ $achievements->currentPage() }} dari {{ $achievements->lastPage() }}
                    </p>
                    <div>{{ $achievements->withQueryString()->links() }}</div>
                </div>
            @endif
        @endif
    </div>

    {{-- ═══════════════════════════
         SUBMIT ACHIEVEMENT MODAL (shared, single instance)
    ═══════════════════════════ --}}
    <div class="modal fade" id="submitAchievementModal" tabindex="-1"
         aria-labelledby="submitModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius:14px;">

                {{-- Header --}}
                <div class="modal-header border-bottom pb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle flex-shrink-0"
                              style="width:36px;height:36px;">
                            <i class="bi bi-send-fill fs-6"></i>
                        </span>
                        <h5 class="modal-title fw-semibold mb-0" id="submitModalLabel">
                            Submit Achievement
                        </h5>
                    </div>
                    <button type="button" class="btn-close" id="submitModalCloseX"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Body --}}
                <div class="modal-body py-4 px-4">

                    {{-- Confirmation message --}}
                    <p class="mb-3 text-dark small">
                        Anda akan mengirimkan prestasi berikut untuk ditinjau oleh administrator:
                    </p>
                    <div class="d-flex align-items-start gap-2 p-3 rounded-3 mb-3"
                         style="background:#f8fafc; border:1px solid #e2e8f0;">
                        <i class="bi bi-trophy-fill text-warning mt-1 flex-shrink-0"></i>
                        <span class="fw-semibold text-dark small" id="submitModalTitle">—</span>
                    </div>

                    {{-- Info alert --}}
                    <div class="alert alert-info d-flex align-items-start gap-2 py-2 px-3 mb-0 small" role="note">
                        <i class="bi bi-info-circle-fill text-info mt-1 flex-shrink-0"></i>
                        <div>
                            <strong>Proses Tinjauan:</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                <li>Setelah dikirim, prestasi akan diteruskan ke administrator untuk ditinjau.</li>
                                <li>Anda <strong>tidak dapat mengedit</strong> prestasi ini selama proses tinjauan berlangsung.</li>
                                <li>Anda akan mendapat notifikasi setelah tinjauan selesai.</li>
                            </ul>
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="modal-footer border-top pt-3">
                    <button type="button"
                            class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1"
                            id="submitModalCancelBtn"
                            data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Batal
                    </button>
                    <button type="button"
                            class="btn btn-success btn-sm d-inline-flex align-items-center gap-2"
                            id="submitModalConfirmBtn">
                        {{-- Normal state --}}
                        <span id="submitBtnNormal" class="d-inline-flex align-items-center gap-2">
                            <i class="bi bi-send-fill"></i> Submit untuk Ditinjau
                        </span>
                        {{-- Loading state --}}
                        <span id="submitBtnLoading" class="d-none align-items-center gap-2">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Mengirim…
                        </span>
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- ═══════════════════════════
         SUCCESS / ERROR TOAST
    ═══════════════════════════ --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:1100;">
        <div id="submitToast" class="toast align-items-center border-0 shadow"
             role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2 small" id="submitToastBody">
                    {{-- content injected by JS --}}
                </div>
                <button type="button" class="btn-close me-2 m-auto"
                        data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════
         DELETE MODALS (rendered outside table)
    ═══════════════════════════ --}}
    @foreach($achievements as $item)
        @if($item->status->value === 'draft')
        <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1"
             aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:12px; border:none;">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-semibold text-danger" id="deleteModalLabel{{ $item->id }}">
                            <i class="bi bi-exclamation-triangle me-2"></i>Hapus Prestasi
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body py-3">
                        <p class="mb-0 small text-break">
                            Apakah Anda yakin ingin menghapus prestasi
                            <strong>{{ $item->title }}</strong>?
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('my-achievements.destroy', $item) }}" method="POST" class="d-inline">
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
    (function () {
        'use strict';

        /* ── Tooltips ── */
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            new bootstrap.Tooltip(el, { trigger: 'hover' });
        });

        /* ── Submit Achievement Modal ── */
        const submitModal       = document.getElementById('submitAchievementModal');
        const submitModalTitle  = document.getElementById('submitModalTitle');
        const confirmBtn        = document.getElementById('submitModalConfirmBtn');
        const cancelBtn         = document.getElementById('submitModalCancelBtn');
        const closeXBtn         = document.getElementById('submitModalCloseX');
        const btnNormal         = document.getElementById('submitBtnNormal');
        const btnLoading        = document.getElementById('submitBtnLoading');

        // Toast elements
        const toastEl           = document.getElementById('submitToast');
        const toastBody         = document.getElementById('submitToastBody');
        const bsToast           = toastEl ? new bootstrap.Toast(toastEl, { delay: 4000 }) : null;
        const bsModal           = submitModal ? new bootstrap.Modal(submitModal) : null;

        // Track the form to submit
        let pendingFormId = null;

        // Populate modal when any trigger button is clicked
        document.querySelectorAll('.btn-submit-trigger').forEach(function (btn) {
            btn.addEventListener('click', function () {
                pendingFormId    = 'submitForm-' + this.dataset.achievementId;
                if (submitModalTitle) {
                    submitModalTitle.textContent = this.dataset.achievementTitle || '—';
                }
                resetSubmitBtn();
            });
        });

        // Reset button to normal state
        function resetSubmitBtn() {
            if (!confirmBtn) return;
            confirmBtn.disabled = false;
            if (cancelBtn)  cancelBtn.disabled = false;
            if (closeXBtn)  closeXBtn.disabled = false;
            btnNormal.classList.remove('d-none');
            btnNormal.classList.add('d-inline-flex');
            btnLoading.classList.add('d-none');
            btnLoading.classList.remove('d-inline-flex');
        }

        // Show toast helper
        function showToast(message, type) {
            if (!bsToast || !toastBody) return;
            const icon  = type === 'success' ? 'bi-check-circle-fill text-success' : 'bi-exclamation-circle-fill text-danger';
            toastEl.className = toastEl.className.replace(/\bbg-\S+/g, '');
            toastEl.classList.add(type === 'success' ? 'bg-success-subtle' : 'bg-danger-subtle');
            toastBody.innerHTML = '<i class="bi ' + icon + ' fs-5"></i><span>' + message + '</span>';
            bsToast.show();
        }

        // Confirm button clicked → submit the hidden form via fetch
        if (confirmBtn) {
            confirmBtn.addEventListener('click', function () {
                if (!pendingFormId) return;

                const form = document.getElementById(pendingFormId);
                if (!form) return;

                // Show loading state, disable all buttons
                confirmBtn.disabled = true;
                if (cancelBtn)  cancelBtn.disabled = true;
                if (closeXBtn)  closeXBtn.disabled = true;
                btnNormal.classList.remove('d-inline-flex');
                btnNormal.classList.add('d-none');
                btnLoading.classList.remove('d-none');
                btnLoading.classList.add('d-inline-flex');

                const formData = new FormData(form);

                fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData,
                })
                .then(function (response) {
                    // Laravel redirects return 302 which fetch follows automatically.
                    // A non-ok *final* response (e.g. 422, 500) is an error.
                    if (!response.ok) {
                        return response.text().then(function () {
                            throw new Error('Terjadi kesalahan saat mengirim prestasi. Silakan coba lagi.');
                        });
                    }
                    // Success — close modal, show toast, then reload to refresh the table
                    if (bsModal) bsModal.hide();
                    showToast('Prestasi berhasil dikirim untuk ditinjau!', 'success');
                    // Small delay so the user sees the toast before page reloads
                    setTimeout(function () { window.location.reload(); }, 1800);
                })
                .catch(function (err) {
                    resetSubmitBtn();
                    if (bsModal) bsModal.hide();
                    showToast(err.message || 'Gagal mengirim prestasi.', 'danger');
                });
            });
        }

        // Reset loading state when modal is fully hidden (e.g. user presses Escape)
        if (submitModal) {
            submitModal.addEventListener('hidden.bs.modal', function () {
                resetSubmitBtn();
                pendingFormId = null;
            });
        }

    })();
    </script>
    @endpush

</div>

</x-app-layout>
