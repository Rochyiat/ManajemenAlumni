<?php

namespace App\Enums;

enum NewsCategory: string
{
    case School = 'school';
    case Alumni = 'alumni';
    case Event = 'event';
    case Scholarship = 'scholarship';

    public function label(): string
    {
        return match ($this) {
            self::School => 'School',
            self::Alumni => 'Alumni',
            self::Event => 'Event',
            self::Scholarship => 'Scholarship',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::School => 'bg-blue-100 text-blue-800',
            self::Alumni => 'bg-purple-100 text-purple-800',
            self::Event => 'bg-green-100 text-green-800',
            self::Scholarship => 'bg-yellow-100 text-yellow-800',
        };
    }
}
