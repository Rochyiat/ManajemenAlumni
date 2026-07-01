<x-app-layout>
    <x-slot name="pageTitle">{{ $achievement->title }}</x-slot>

    <div class="py-4">

        {{-- Back button --}}
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('public-achievements.index') }}"
           class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 mb-4">
            <i class="bi bi-arrow-left"></i> Back to Achievements
        </a>

        <div class="row g-4">

            {{-- ─── Main Content ─── --}}
            <div class="col-lg-8">

                <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                    {{-- Photo --}}
                    @if($achievement->photo)
                        <img src="{{ $achievement->photo_url }}"
                             alt="{{ $achievement->title }}"
                             class="img-fluid rounded mb-4 w-100"
                             style="max-height:450px; object-fit:cover;"
                             loading="lazy">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded mb-4"
                             style="height:300px;">
                            <i class="bi bi-trophy fs-1 text-secondary"></i>
                        </div>
                    @endif

                    {{-- Badges --}}
                    <div class="d-flex gap-2 mb-3 flex-wrap">
                        <span class="badge bg-light text-dark border">{{ $achievement->type_label }}</span>
                        <span class="badge bg-light text-dark border">{{ $achievement->level_label }}</span>
                        @if($achievement->is_featured)
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-star-fill text-warning me-1"></i>Featured
                            </span>
                        @endif
                    </div>

                    {{-- Title --}}
                    <h1 class="fw-bold mb-3">{{ $achievement->title }}</h1>

                    {{-- Alumni info --}}
                    <div class="d-flex align-items-center gap-3 text-muted small mb-4 flex-wrap">
                        <span><i class="bi bi-person me-1"></i>{{ $achievement->alumni?->full_name ?? 'Unknown' }}</span>
                        @if($achievement->alumni?->department)
                            <span><i class="bi bi-building me-1"></i>{{ $achievement->alumni->department->name }}</span>
                        @endif
                        @if($achievement->alumni?->graduationYear)
                            <span><i class="bi bi-mortarboard me-1"></i>Class of {{ $achievement->alumni->graduationYear->year }}</span>
                        @endif
                    </div>

                    {{-- Details grid --}}
                    <div class="row g-3 mb-4">
                        @if($achievement->organization)
                            <div class="col-sm-6">
                                <div class="bg-light rounded-3 p-3">
                                    <span class="small text-muted d-block mb-1">
                                        <i class="bi bi-building me-1"></i>Organization
                                    </span>
                                    <span class="fw-semibold text-dark">{{ $achievement->organization }}</span>
                                </div>
                            </div>
                        @endif
                        @if($achievement->achievement_date)
                            <div class="col-sm-6">
                                <div class="bg-light rounded-3 p-3">
                                    <span class="small text-muted d-block mb-1">
                                        <i class="bi bi-calendar3 me-1"></i>Achievement Date
                                    </span>
                                    <span class="fw-semibold text-dark">{{ $achievement->achievement_date->format('d M Y') }}</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Description --}}
                    @if($achievement->description)
                        <div class="fs-5 lh-lg" style="max-width:750px;">
                            {!! nl2br(e($achievement->description)) !!}
                        </div>
                    @endif

                </div>

            </div>

            {{-- ─── Sidebar ─── --}}
            @if($relatedAchievements->isNotEmpty())
                <div class="col-lg-4">
                    <div class="bg-white rounded-4 shadow-sm p-4">
                        <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-link-45deg text-primary"></i> Related Achievements
                        </h5>
                        @foreach($relatedAchievements as $related)
                            <a href="{{ route('public-achievements.show', $related->slug) }}"
                               class="text-decoration-none d-block mb-3">
                                <div class="d-flex gap-3">
                                    @if($related->photo)
                                        <img src="{{ $related->photo_url }}"
                                             alt="{{ $related->title }}"
                                             class="rounded flex-shrink-0"
                                             style="width:60px; height:60px; object-fit:cover;"
                                             loading="lazy">
                                    @else
                                        <div class="bg-light rounded flex-shrink-0 d-flex align-items-center justify-content-center"
                                             style="width:60px; height:60px;">
                                            <i class="bi bi-trophy text-secondary" style="font-size:1.2rem;"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="small fw-semibold text-dark mb-1"
                                             style="display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                            {{ $related->title }}
                                        </div>
                                        <span class="small text-muted">
                                            <i class="bi bi-person me-1"></i>{{ $related->alumni?->full_name ?? 'Unknown' }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                            @if(!$loop->last)
                                <hr class="my-2">
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

    </div>
</x-app-layout>