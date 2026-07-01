{{--
    A reusable Bootstrap confirmation modal for delete / destructive actions.
    Wires up automatically via the global openConfirmModal() JS helper.

    Usage — include once per page (typically at bottom of blade):
    <x-confirm-modal
        id="deleteModal"
        title="Delete Record"
        message="Are you sure? This action cannot be undone."
        confirm-label="Delete"
        confirm-class="btn-danger"
        form-id="confirmDeleteForm"
    />

    Then on the trigger button:
    <button onclick="openConfirmModal('deleteModal', '{{ route('items.destroy', $item) }}', '{{ $item->name }}')"
            class="btn btn-sm btn-outline-danger">Delete</button>

    The JS helper is injected once via @once/@push('scripts').

    Props:
      id            (default 'confirmModal')
      title         (default 'Confirm Action')
      message       (default 'Are you sure you want to proceed?')
      nameLabel     (default '') — if set, shows a "target name" placeholder span
      confirmLabel  (default 'Confirm')
      confirmClass  (default 'btn-primary')
      method        (default 'DELETE') — spoofed method
      formId        (default 'confirmModalForm')
--}}
@props([
    'id'           => 'confirmModal',
    'title'        => 'Confirm Action',
    'message'      => 'Are you sure you want to proceed?',
    'nameLabel'    => '',
    'confirmLabel' => 'Confirm',
    'confirmClass' => 'btn-primary',
    'method'       => 'DELETE',
    'formId'       => 'confirmModalForm',
])

<div class="modal fade" id="{{ $id }}" tabindex="-1"
     aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center py-4 px-4">

                {{-- Danger icon --}}
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 mb-3"
                     style="width:60px; height:60px;">
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size:1.6rem;"></i>
                </div>

                <h6 class="fw-semibold mb-2" id="{{ $id }}Label">{{ $title }}</h6>
                <p class="text-muted small mb-1">{{ $message }}</p>

                @if($nameLabel)
                    <p class="fw-semibold small mb-0" id="{{ $id }}_name"></p>
                @endif

            </div>
            <div class="modal-footer border-0 pt-0 d-flex justify-content-center gap-2 pb-4">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4"
                        data-bs-dismiss="modal">Cancel</button>

                <form id="{{ $formId }}" method="POST" class="d-inline">
                    @csrf
                    @if(strtoupper($method) !== 'POST')
                        @method($method)
                    @endif
                    <button type="submit" class="btn btn-sm px-4 {{ $confirmClass }}">
                        {{ $confirmLabel }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Inject helper JS once per page --}}
@once
@push('scripts')
<script>
/**
 * openConfirmModal(modalId, actionUrl, itemName)
 *   modalId  — id of the <x-confirm-modal> element (default 'confirmModal')
 *   actionUrl — form action URL
 *   itemName  — optional display name shown in the modal body
 */
function openConfirmModal(modalId, actionUrl, itemName) {
    var modalEl = document.getElementById(modalId);
    if (!modalEl) return;

    // Update form action
    var form = modalEl.querySelector('form');
    if (form) form.action = actionUrl;

    // Update item name if placeholder exists
    var nameEl = document.getElementById(modalId + '_name');
    if (nameEl) nameEl.textContent = itemName || '';

    bootstrap.Modal.getOrCreateInstance(modalEl).show();
}
</script>
@endpush
@endonce
