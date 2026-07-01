@props([
    'name',
    'show' => false,
    'maxWidth' => 'md'
])

@php
$bsSize = match($maxWidth) {
    'sm'  => 'modal-sm',
    'lg'  => 'modal-lg',
    'xl'  => 'modal-xl',
    '2xl' => 'modal-lg',
    default => '',
};
@endphp

<div
    class="modal fade"
    id="modal-{{ $name }}"
    tabindex="-1"
    aria-labelledby="modal-{{ $name }}-label"
    aria-hidden="true"
    @if($show) data-bs-show="true" @endif
>
    <div class="modal-dialog {{ $bsSize }} modal-dialog-centered">
        <div class="modal-content">
            {{ $slot }}
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
// Helper: dispatch open/close-modal events to show/hide Bootstrap modals
window.addEventListener('open-modal', function(e) {
    var el = document.getElementById('modal-' + e.detail);
    if (el) bootstrap.Modal.getOrCreateInstance(el).show();
});
window.addEventListener('close-modal', function(e) {
    var el = document.getElementById('modal-' + e.detail);
    if (el) bootstrap.Modal.getOrCreateInstance(el).hide();
});
</script>
@endpush
@endonce
