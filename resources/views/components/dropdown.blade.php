@props(['align' => 'end', 'width' => 'auto', 'contentClasses' => ''])

<div class="dropdown">
    <span data-bs-toggle="dropdown" aria-expanded="false" style="cursor:pointer;">
        {{ $trigger }}
    </span>
    <ul class="dropdown-menu dropdown-menu-{{ $align }} shadow {{ $contentClasses }}" style="min-width:{{ $width === 'auto' ? '160px' : $width }}">
        {{ $content }}
    </ul>
</div>
