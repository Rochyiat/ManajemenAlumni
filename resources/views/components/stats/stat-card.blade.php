@props(['title', 'value', 'icon' => '📊', 'color' => 'primary', 'link' => null, 'subtitle' => null])

@php
    $map = [
        'blue'      => ['hex' => '#0d6efd', 'bs' => 'primary'],
        'green'     => ['hex' => '#198754', 'bs' => 'success'],
        'yellow'    => ['hex' => '#ffc107', 'bs' => 'warning'],
        'purple'    => ['hex' => '#6f42c1', 'bs' => 'primary'],
        'red'       => ['hex' => '#dc3545', 'bs' => 'danger'],
        'indigo'    => ['hex' => '#6610f2', 'bs' => 'primary'],
        'pink'      => ['hex' => '#d63384', 'bs' => 'danger'],
        'gray'      => ['hex' => '#6c757d', 'bs' => 'secondary'],
        'primary'   => ['hex' => '#0d6efd', 'bs' => 'primary'],
        'success'   => ['hex' => '#198754', 'bs' => 'success'],
        'warning'   => ['hex' => '#ffc107', 'bs' => 'warning'],
        'danger'    => ['hex' => '#dc3545', 'bs' => 'danger'],
        'secondary' => ['hex' => '#6c757d', 'bs' => 'secondary'],
        'info'      => ['hex' => '#0dcaf0', 'bs' => 'info'],
    ];
    $c = $map[$color] ?? $map['primary'];
@endphp

<div class="card shadow-sm h-100 border-0" style="border-radius:12px;">
    <div class="card-body d-flex align-items-center gap-3">
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:48px;height:48px;font-size:1.4rem;background:{{ $c['hex'] }}1A;color:{{ $c['hex'] }};">
            {{ $icon }}
        </div>
        <div class="flex-grow-1 min-w-0">
            <p class="text-muted mb-0" style="font-size:.78rem;">{{ $title }}</p>
            <p class="fw-bold mb-0 text-{{ $c['bs'] }}" style="font-size:1.6rem;line-height:1.2;">{{ $value }}</p>
            @if($subtitle)
                <p class="text-muted mb-0" style="font-size:.72rem;">{{ $subtitle }}</p>
            @endif
        </div>
        @if($link)
            <a href="{{ $link }}" class="btn btn-link btn-sm text-{{ $c['bs'] }} text-decoration-none flex-shrink-0" style="font-size:.78rem;">View &rarr;</a>
        @endif
    </div>
</div>
