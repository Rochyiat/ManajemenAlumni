<?php

namespace App\Enums;

enum DocumentType: string
{
    case Diploma = 'diploma';
    case AcademicTranscript = 'academic_transcript';
    case Certificate = 'certificate';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Diploma => 'Diploma',
            self::AcademicTranscript => 'Academic Transcript',
            self::Certificate => 'Certificate',
            self::Other => 'Other',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Diploma => 'bg-blue-100 text-blue-800',
            self::AcademicTranscript => 'bg-green-100 text-green-800',
            self::Certificate => 'bg-purple-100 text-purple-800',
            self::Other => 'bg-gray-100 text-gray-800',
        };
    }
}
