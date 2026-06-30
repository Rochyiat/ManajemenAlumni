<?php

namespace App\Services;

use App\Models\SchoolClass;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClassService
{
    public function getPaginated(string $search = '', string $sort = 'asc', int $perPage = 10): LengthAwarePaginator
    {
        return SchoolClass::query()
            ->with(['department', 'graduationYear'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhereHas('department', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('graduationYear', fn ($q) => $q->where('year', 'like', "%{$search}%"));
                });
            })
            ->orderBy('name', $sort === 'desc' ? 'desc' : 'asc')
            ->paginate($perPage);
    }

    public function create(array $data): SchoolClass
    {
        return SchoolClass::create($data);
    }

    public function update(SchoolClass $schoolClass, array $data): SchoolClass
    {
        $schoolClass->update($data);

        return $schoolClass;
    }

    public function delete(SchoolClass $schoolClass): bool
    {
        return $schoolClass->delete();
    }
}
