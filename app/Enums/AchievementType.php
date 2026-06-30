<?php

namespace App\Enums;

enum AchievementType: string
{
    case Academic = 'academic';
    case Professional = 'professional';
    case Competition = 'competition';
    case Entrepreneurship = 'entrepreneurship';
    case Research = 'research';
    case Innovation = 'innovation';
    case CommunityService = 'community_service';
    case Sports = 'sports';
    case Arts = 'arts';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Academic => 'Academic',
            self::Professional => 'Professional',
            self::Competition => 'Competition',
            self::Entrepreneurship => 'Entrepreneurship',
            self::Research => 'Research',
            self::Innovation => 'Innovation',
            self::CommunityService => 'Community Service',
            self::Sports => 'Sports',
            self::Arts => 'Arts',
            self::Other => 'Other',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Academic => 'bg-blue-100 text-blue-800',
            self::Professional => 'bg-indigo-100 text-indigo-800',
            self::Competition => 'bg-red-100 text-red-800',
            self::Entrepreneurship => 'bg-green-100 text-green-800',
            self::Research => 'bg-purple-100 text-purple-800',
            self::Innovation => 'bg-yellow-100 text-yellow-800',
            self::CommunityService => 'bg-teal-100 text-teal-800',
            self::Sports => 'bg-orange-100 text-orange-800',
            self::Arts => 'bg-pink-100 text-pink-800',
            self::Other => 'bg-gray-100 text-gray-800',
        };
    }
}
