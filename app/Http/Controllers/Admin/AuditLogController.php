<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\AuditLog; // nanti bisa dipakai jika ada model

class AuditLogController extends Controller
{
    public function index()
    {
        // $logs = AuditLog::latest()->get();
        return view('admin.data_audit.audit_logs');
    }
}
