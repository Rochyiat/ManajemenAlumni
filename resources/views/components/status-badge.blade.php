{{--
    Renders a consistent Bootstrap pill badge for any status string used in the app.

    Usage:
    <x-status-badge status="published" />
    <x-status-badge status="bekerja" />
    <x-status-badge status="approved" />

    Props:
      status  (required) — raw status string from database
      size    (optional, 'sm'|'') — sm adds smaller font-size style
--}}
@props(['status', 'size' => ''])

@php
$map = [
    // Publication / content statuses
    'draft'                => ['bg-secondary',         'Draft'],
    'published'            => ['bg-success',           'Published'],
    'archived'             => ['bg-danger',            'Archived'],

    // Achievement workflow
    'submitted'            => ['bg-primary',           'Submitted'],
    'under_review'         => ['bg-info text-dark',    'Under Review'],
    'needs_revision'       => ['bg-warning text-dark', 'Needs Revision'],
    'approved'             => ['bg-success',           'Approved'],
    'rejected'             => ['bg-danger',            'Rejected'],
    'featured'             => ['bg-purple text-white', 'Featured'],

    // Legalization workflow
    'document_verification'=> ['bg-info text-dark',    'Verification'],
    'processing'           => ['bg-primary',           'Processing'],
    'ready_for_pickup'     => ['bg-success',           'Ready for Pickup'],
    'completed'            => ['bg-success',           'Completed'],
    'cancelled'            => ['bg-secondary',         'Cancelled'],

    // Employment (tracer / alumni)
    'bekerja'              => ['bg-success',           'Bekerja'],
    'kuliah'               => ['bg-primary',           'Kuliah'],
    'wirausaha'            => ['bg-warning text-dark', 'Wirausaha'],
    'belum_bekerja'        => ['bg-danger',            'Belum Bekerja'],

    // Job posting
    'open'                 => ['bg-success',           'Open'],
    'closed'               => ['bg-danger',            'Closed'],
    'expired'              => ['bg-secondary',         'Expired'],

    // Generic
    'active'               => ['bg-success',           'Active'],
    'inactive'             => ['bg-secondary',         'Inactive'],
    'pending'              => ['bg-warning text-dark', 'Pending'],
    'locked'               => ['bg-danger',            'Locked'],
    'unlocked'             => ['bg-success',           'Unlocked'],
];

$lower = strtolower($status ?? '');
[$bg, $label] = $map[$lower] ?? ['bg-secondary', ucfirst(str_replace('_', ' ', $status ?? ''))];

// Override purple (not a native BS colour) with inline style
$style = $bg === 'bg-purple text-white' ? 'background:#6f42c1;' : '';
$bgClass = $bg === 'bg-purple text-white' ? 'text-white' : $bg;
@endphp

<span class="badge rounded-pill {{ $bgClass }}"
      @if($style) style="{{ $style }}{{ $size === 'sm' ? ' font-size:.68rem;' : '' }}" @elseif($size === 'sm') style="font-size:.68rem;" @endif>
    {{ $label }}
</span>
