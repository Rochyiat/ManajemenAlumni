<?php

namespace App\Services;

use App\Models\GraduationYear;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GraduationYearService
{
    public function getPaginated(string $search = '', string $sort = 'asc', int $perPage = 10): LengthAwarePaginator
    {
        return GraduationYear::query()
            ->when($search, fn ($query, $search) => $query->where('year', 'like', "%{$search}%"))
            ->orderBy('year', $sort === 'desc' ? 'desc' : 'asc')
            ->paginate($perPage);
    }

    public function create(array $data): GraduationYear
    {
        return GraduationYear::create($data);
    }

    public function update(GraduationYear $graduationYear, array $data): GraduationYear
    {
        $graduationYear->update($data);

        return $graduationYear;
    }

    public function delete(GraduationYear $graduationYear): bool
    {
        return $graduationYear->delete();
    }
}
