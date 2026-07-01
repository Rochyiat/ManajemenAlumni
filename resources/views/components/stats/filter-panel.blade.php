@props(['departments' => [], 'graduationYears' => [], 'filters' => []])

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">

            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label form-label-sm mb-1">Graduation Year</label>
                <select name="graduation_year" class="form-select form-select-sm">
                    <option value="">All Years</option>
                    @foreach($graduationYears as $year)
                        <option value="{{ $year->id }}" {{ ($filters['graduation_year'] ?? '') == $year->id ? 'selected' : '' }}>
                            {{ $year->year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label class="form-label form-label-sm mb-1">Department</label>
                <select name="department" class="form-select form-select-sm">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ ($filters['department'] ?? '') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    Apply Filters
                </button>
                <a href="{{ request()->url() }}" class="btn btn-outline-secondary btn-sm">
                    Reset
                </a>
            </div>

        </form>
    </div>
</div>
