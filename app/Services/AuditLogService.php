<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogService
{
    public static function log(
        string $module,
        string $action,
        ?string $description = null,
        mixed $oldData = null,
        mixed $newData = null,
        ?string $event = null,
    ): AuditLog {
        $user = Auth::user();

        return AuditLog::create([
            'user_id'    => $user?->id,
            'event'      => $event ?? $action,
            'module'     => $module,
            'action'     => $action,
            'description' => $description,
            'old_values' => $oldData,
            'new_values' => $newData,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'url'        => Request::fullUrl(),
            'method'     => Request::method(),
        ]);
    }
}
