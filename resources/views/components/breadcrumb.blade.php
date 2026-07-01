{{--
    Renders a Bootstrap breadcrumb nav.

    Usage:
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Alumni',    'url' => route('alumni-management.index')],
        ['label' => 'Detail'],   // no url = current / active
    ]" />

    Props:
      items  (array) — each item: ['label' => string, 'url' => string (optional)]
--}}
@props(['items' => []])

@if(count($items))
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0" style="font-size:.78rem;">
        @foreach($items as $item)
            @if(!$loop->last)
                <li class="breadcrumb-item">
                    @if(!empty($item['url']))
                        <a href="{{ $item['url'] }}" class="text-decoration-none text-primary">{{ $item['label'] }}</a>
                    @else
                        {{ $item['label'] }}
                    @endif
                </li>
            @else
                <li class="breadcrumb-item active" aria-current="page">{{ $item['label'] }}</li>
            @endif
        @endforeach
    </ol>
</nav>
@endif
