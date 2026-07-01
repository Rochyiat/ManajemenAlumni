<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="h5 mb-0 fw-semibold">{{ __('Alumni Detail') }} — {{ $alumni->full_name }}</h2>
            <div class="d-flex align-items-center gap-2">
                @can('update alumni', $alumni)
                    <a href="{{ route('alumni-management.edit', $alumni) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                @endcan
                <a href="{{ route('alumni-management.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid py-3">
        <div class="row g-4">
            {{-- Profile Photo & Summary --}}
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body text-center py-4">
                        @if($alumni->profile_photo)
                            <img src="{{ $alumni->profile_photo_url }}" alt="{{ $alumni->full_name }}"
                                class="rounded-circle object-fit-cover mb-3" width="128" height="128">
                        @else
                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold mx-auto mb-3"
                                style="width:128px;height:128px;font-size:2.5rem;">
                                {{ strtoupper(substr($alumni->full_name, 0, 1)) }}
                            </div>
                        @endif
                        <h5 class="fw-bold mb-2">{{ $alumni->full_name }}</h5>
                        @if($alumni->employment_status)
                            <span class="badge rounded-pill
                                {{ $alumni->employment_status === 'bekerja' ? 'bg-success' : '' }}
                                {{ $alumni->employment_status === 'kuliah' ? 'bg-primary' : '' }}
                                {{ $alumni->employment_status === 'wirausaha' ? 'bg-warning text-dark' : '' }}
                                {{ $alumni->employment_status === 'belum_bekerja' ? 'bg-danger' : '' }}">
                                {{ ucfirst(str_replace('_', ' ', $alumni->employment_status)) }}
                            </span>
                        @endif
                        @if($alumni->user)
                            <p class="mt-2 text-muted small">{{ $alumni->user->email }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-8 col-lg-9">
                <div class="d-flex flex-column gap-4">
                    {{-- Personal Information --}}
                    <div class="card border-0 shadow-sm" style="border-radius:12px;">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-3">Personal Information</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="text-muted small">NIS</div>
                                    <div>{{ $alumni->nis ?: '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">NISN</div>
                                    <div>{{ $alumni->nisn }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Gender</div>
                                    <div>{{ $alumni->gender ? ucfirst($alumni->gender) : '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Birth Place, Date</div>
                                    <div>{{ $alumni->birth_place ? $alumni->birth_place . ', ' : '' }}{{ $alumni->birth_date?->format('d M Y') ?: '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Phone</div>
                                    <div>{{ $alumni->phone ?: '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Email</div>
                                    <div>{{ $alumni->email ?: '-' }}</div>
                                </div>
                                <div class="col-12">
                                    <div class="text-muted small">Address</div>
                                    <div>{{ $alumni->address ?: '-' }}</div>
                                </div>
                                @if($alumni->bio)
                                    <div class="col-12">
                                        <div class="text-muted small">Bio</div>
                                        <div>{{ $alumni->bio }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Academic Information --}}
                    <div class="card border-0 shadow-sm" style="border-radius:12px;">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-3">Academic Information</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="text-muted small">Department</div>
                                    <div>{{ $alumni->department?->name ?: '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Graduation Year</div>
                                    <div>{{ $alumni->graduationYear?->year ?: '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Class</div>
                                    <div>{{ $alumni->schoolClass?->name ?: '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Education Level</div>
                                    <div>{{ $alumni->education_level ?: '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">University</div>
                                    <div>{{ $alumni->current_university ?: '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Major</div>
                                    <div>{{ $alumni->major ?: '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Employment Information --}}
                    <div class="card border-0 shadow-sm" style="border-radius:12px;">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-3">Employment Information</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="text-muted small">Status</div>
                                    <div>{{ $alumni->employment_status ? ucfirst(str_replace('_', ' ', $alumni->employment_status)) : '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Company</div>
                                    <div>{{ $alumni->company_name ?: '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Position</div>
                                    <div>{{ $alumni->job_position ?: '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Salary</div>
                                    <div>{{ $alumni->salary ? 'Rp ' . number_format($alumni->salary, 0, ',', '.') : '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Contact & Social --}}
                    <div class="card border-0 shadow-sm" style="border-radius:12px;">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-3">Contact & Social</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="text-muted small">LinkedIn</div>
                                    <div>
                                        @if($alumni->linkedin)
                                            <a href="{{ $alumni->linkedin }}" target="_blank" class="text-primary">{{ $alumni->linkedin }}</a>
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">Instagram</div>
                                    <div>
                                        @if($alumni->instagram)
                                            <a href="https://instagram.com/{{ ltrim($alumni->instagram, '@') }}" target="_blank" class="text-primary">{{ $alumni->instagram }}</a>
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
