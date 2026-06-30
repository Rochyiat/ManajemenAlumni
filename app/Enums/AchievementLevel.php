<?php

namespace App\Enums;

enum AchievementLevel: string
{
    case School = 'school';
    case District = 'district';
    case City = 'city';
    case Provincial = 'provincial';
    case National = 'national';
    case International = 'international';

    public function label(): string
    {
        return match ($this) {
            self::School => 'School',
            self::District => 'District',
            self::City => 'City',
            self::Provincial => 'Provincial',
            self::National => 'National',
            self::International => 'International',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::School => 'bg-gray-100 text-gray-800',
            self::District => 'bg-blue-100 text-blue-800',
            self::City => 'bg-green-100 text-green-800',
            self::Provincial => 'bg-yellow-100 text-yellow-800',
            self::National => 'bg-orange-100 text-orange-800',
            self::International => 'bg-red-100 text-red-800',
        };
    }
}
