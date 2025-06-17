<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Journal;

class JournalController extends Controller
{
    public function index()
    {
        $journals = Journal::latest()->get();
        return view('admin.data_journal.journals', compact('journals'));
    }

    public function create()
    {
        return view('admin.data_journal.create');
    }

    public function edit()
    {
        $journal = Journal::first();
        return view('admin.data_journal.edit', compact('journal'));
    }

    public function show()
    {
        $journal = Journal::first();
        return view('admin.data_journal.show', compact('journal'));
    }
}
