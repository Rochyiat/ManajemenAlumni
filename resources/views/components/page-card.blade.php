{{--
    A consistent card shell used as the primary content container on every page.

    Usage:
    <x-page-card>
        ... content ...
    </x-page-card>

    <x-page-card title="Section Title">
        ... content ...
    </x-page-card>

    Props:
      title      (optional) — card header title
      titleIcon  (optional) — Bootstrap Icon name (without "bi-") shown next to title
      flush      (bool, default false) — removes card-body padding (use for tables)
      class      (string) — extra classes merged onto the card div
--}}
@props([
    'title'     => null,
    'titleIcon' => null,
    'flush'     => false,
])

<div {{ $attributes->merge(['class' => 'card border-0 shadow-sm']) }} style="border-radius:12px;">
    @if($title)
        <div class="card-header bg-transparent border-bottom d-flex align-items-center gap-2 py-3">
            @if($titleIcon)
                <i class="bi bi-{{ $titleIcon }} text-primary"></i>
            @endif
            <h6 class="mb-0 fw-semibold">{{ $title }}</h6>
        </div>
    @endif

    @if($flush)
        {{ $slot }}
    @else
        <div class="card-body">
            {{ $slot }}
        </div>
    @endif
</div>
