<?php

namespace App\Services;

use App\Models\LegalizationRequest;

class LegalizationNumberService
{
    public function generate(): string
    {
        return LegalizationRequest::generateRequestNumber();
    }
}
