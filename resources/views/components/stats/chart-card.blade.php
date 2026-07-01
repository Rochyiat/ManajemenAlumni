@props(['title', 'id', 'type' => 'bar', 'height' => '300'])

<div class="card shadow-sm h-100 border-0" style="border-radius:12px;">
    <div class="card-body">
        <h6 class="fw-semibold mb-3">{{ $title }}</h6>
        <div style="position:relative; height:{{ $height }}px;">
            <canvas id="{{ $id }}"></canvas>
        </div>
    </div>
</div>
