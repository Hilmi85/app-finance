<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\Journal; // bisa diaktifkan jika sudah ada model

class JournalController extends Controller
{
    public function index()
    {
        // $journals = Journal::latest()->get();
        return view('admin.journals');
    }
}
