<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index(Request $request)
{
    $query = AuditLog::with('user');

    if ($request->filled('user')) {
        $userName = $request->input('user');
        $query->whereHas('user', function($q) use ($userName) {
            $q->where('name', 'like', "%{$userName}%");
        });
    }

    if ($request->filled('action')) {
        $query->where('action', $request->input('action'));
    }

    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->input('date_from'));
    }

    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->input('date_to'));
    }

    $logs = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        return view('modules.data_audit.audit_logs', compact('logs'));
}

}
