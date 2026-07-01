{{--
    Usage:
    <x-page-header title="Departments" icon="building">
        <a href="..." class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Add</a>
    </x-page-header>

    Props:
      title      (required) — page title string
      icon       (optional) — Bootstrap Icons name without "bi-" prefix
      back       (optional) — URL for a back button
      backLabel  (optional, default "Back") — back button label
      $slot      — action buttons / extra content on the right
--}}
@props([
    'title',
    'icon'      => null,
    'back'      => null,
    'backLabel' => 'Back',
])

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
    {{-- Left: icon + title --}}
    <div class="d-flex align-items-center gap-2">
        @if($icon)
            <i class="bi bi-{{ $icon }} text-primary fs-5"></i>
        @endif
        <h1 class="h5 mb-0 fw-semibold">{{ $title }}</h1>
    </div>

    {{-- Right: action buttons + optional back --}}
    <div class="d-flex align-items-center gap-2 flex-wrap">
        {{ $slot }}
        @if($back)
            <a href="{{ $back }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>{{ $backLabel }}
            </a>
        @endif
    </div>
</div>
