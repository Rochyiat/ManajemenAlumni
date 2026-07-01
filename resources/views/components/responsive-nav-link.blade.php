@props(['active' => false])

<a {{ $attributes->merge(['class' => 'nav-link d-block' . ($active ? ' active fw-semibold' : ' text-muted')]) }}>
    {{ $slot }}
</a>
