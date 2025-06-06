<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\Approval; // nanti kalau sudah ada model

class ApprovalController extends Controller
{
    public function index()
    {
        // $approvals = Approval::all();
        return view('admin.data_approval.approvals');
    }
}
