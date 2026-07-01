<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0 fw-semibold">Dashboard Tracer Study</h5>
    </x-slot>

    <x-slot name="pageTitle">Dashboard Tracer Study</x-slot>

    {{-- Stat Cards Row 1 --}}
    <div class="row g-4 mb-4">

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card h-100 shadow-sm border-0" style="border-left: 4px solid #2563eb !important;">
                <div class="card-body">
                    <p class="text-uppercase fw-bold mb-1" style="font-size:.72rem; color:#64748b; letter-spacing:.05em;">Total Alumni</p>
                    <p class="mb-0 fw-bold" style="font-size:2rem; color:#1e293b;">{{ $stats['total_alumni'] }}</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card h-100 shadow-sm border-0" style="border-left: 4px solid #16a34a !important;">
                <div class="card-body">
                    <p class="text-uppercase fw-bold mb-1" style="font-size:.72rem; color:#64748b; letter-spacing:.05em;">Alumni Bekerja</p>
                    <p class="mb-0 fw-bold" style="font-size:2rem; color:#1e293b;">{{ $stats['alumni_bekerja'] }}</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card h-100 shadow-sm border-0" style="border-left: 4px solid #06b6d4 !important;">
                <div class="card-body">
                    <p class="text-uppercase fw-bold mb-1" style="font-size:.72rem; color:#64748b; letter-spacing:.05em;">Alumni Kuliah</p>
                    <p class="mb-0 fw-bold" style="font-size:2rem; color:#1e293b;">{{ $stats['alumni_kuliah'] }}</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card h-100 shadow-sm border-0" style="border-left: 4px solid #ca8a04 !important;">
                <div class="card-body">
                    <p class="text-uppercase fw-bold mb-1" style="font-size:.72rem; color:#64748b; letter-spacing:.05em;">Alumni Wirausaha</p>
                    <p class="mb-0 fw-bold" style="font-size:2rem; color:#1e293b;">{{ $stats['alumni_wirausaha'] }}</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card h-100 shadow-sm border-0" style="border-left: 4px solid #dc2626 !important;">
                <div class="card-body">
                    <p class="text-uppercase fw-bold mb-1" style="font-size:.72rem; color:#64748b; letter-spacing:.05em;">Belum Bekerja</p>
                    <p class="mb-0 fw-bold" style="font-size:2rem; color:#1e293b;">{{ $stats['belum_bekerja'] }}</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card h-100 shadow-sm border-0" style="border-left: 4px solid #475569 !important;">
                <div class="card-body">
                    <p class="text-uppercase fw-bold mb-1" style="font-size:.72rem; color:#64748b; letter-spacing:.05em;">Total Legalisir Ijazah</p>
                    <p class="mb-0 fw-bold" style="font-size:2rem; color:#1e293b;">
                        {{ $stats['total_legalisir'] }}
                        <small class="fw-normal text-muted" style="font-size:1rem;">lembar</small>
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- CTA Panel --}}
    <div class="card shadow-sm border-0">
        <div class="card-body d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3">
            <p class="mb-0 text-muted">
                Ingin mengelola data biodata perorangan atau melakukan simulasi tambah/edit data?
            </p>
            <a href="{{ route('alumni.index') }}" class="btn btn-primary btn-sm flex-shrink-0">
                Buka Manajemen Alumni &rarr;
            </a>
        </div>
    </div>

</x-app-layout>
