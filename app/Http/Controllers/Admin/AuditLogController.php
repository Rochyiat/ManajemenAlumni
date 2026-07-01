<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuditLog::with('user');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('module', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($module = $request->input('module')) {
            $query->where('module', $module);
        }

        if ($action = $request->input('action')) {
            $query->where('action', $action);
        }

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($dateRange = $request->input('date_range')) {
            $query->when($dateRange === 'today', fn ($q) => $q->whereDate('created_at', today()))
                  ->when($dateRange === '7days', fn ($q) => $q->where('created_at', '>=', now()->subDays(7)))
                  ->when($dateRange === '30days', fn ($q) => $q->where('created_at', '>=', now()->subDays(30)));
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $sort = $request->input('sort', 'desc');
        $query->orderBy('created_at', $sort);

        $logs = $query->paginate(25)->withQueryString();

        $stats = [
            'total'     => AuditLog::count(),
            'today'     => AuditLog::whereDate('created_at', today())->count(),
            'failed_logins' => AuditLog::where('action', 'LOGIN')->where('description', 'like', '%gagal%')->count(),
            'critical'  => AuditLog::whereIn('action', ['DELETE', 'REJECT'])->count(),
        ];

        $modules = AuditLog::select('module')->distinct()->pluck('module');
        $actions = AuditLog::select('action')->distinct()->pluck('action');
        $users   = \App\Models\User::whereHas('auditLogs')->select('id', 'name')->get();

        return view('admin.audit-logs.index', compact('logs', 'stats', 'modules', 'actions', 'users'));
    }

    public function show(AuditLog $auditLog): View
    {
        $auditLog->load('user');
        return view('admin.audit-logs.show', compact('auditLog'));
    }
}
