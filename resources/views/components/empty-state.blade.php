{{--
    Displayed when a list / table has no data.

    Usage:
    <x-empty-state
        icon="people"
        title="No alumni found"
        message="Get started by adding a new alumni record."
    >
        <a href="..." class="btn btn-primary btn-sm">Add Alumni</a>
    </x-empty-state>

    Props:
      icon     (optional, default "inbox") — Bootstrap Icons name without "bi-"
      title    (optional) — bold heading
      message  (optional) — secondary description
      $slot    — action button(s)
--}}
@props([
    'icon'    => 'inbox',
    'title'   => 'No data found',
    'message' => null,
])

<div class="text-center py-5 px-3">
    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-secondary bg-opacity-10 mb-3"
         style="width:72px; height:72px;">
        <i class="bi bi-{{ $icon }} text-secondary" style="font-size:2rem;"></i>
    </div>
    <h6 class="fw-semibold text-dark mb-1">{{ $title }}</h6>
    @if($message)
        <p class="text-muted small mb-3">{{ $message }}</p>
    @else
        <div class="mb-3"></div>
    @endif
    {{ $slot }}
</div>
