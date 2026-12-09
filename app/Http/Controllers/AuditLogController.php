<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $module = trim((string) $request->query('module'));
        $action = trim((string) $request->query('action'));

        $logs = AuditLog::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('user_name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($module !== '', function ($query) use ($module) {
                $query->where('module', $module);
            })
            ->when($action !== '', function ($query) use ($action) {
                $query->where('action', $action);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Menjaga filter saat pindah halaman

        return view('admin.audit-logs', compact('logs', 'search', 'module', 'action'));
    }
}