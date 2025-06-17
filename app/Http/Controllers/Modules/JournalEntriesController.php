<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Journal_entry;

class JournalEntriesController extends Controller
{
    public function index()
    {
        $entries = Journal_entry::latest()->get();
        return view('modules.data_journalentries.entries', compact('entries'));
    }

    public function create()
    {
        return view('modules.data_journalentries.create', [
            'entries' => Journal_entry::latest()->get()
        ]);
    }

    public function show($id)
    {
        $entry = Journal_entry::find($id);

        if (!$entry) {
            return redirect()->route('entries.index')->with('error', 'Entry tidak ditemukan.');
        }

        return view('modules.data_journalentries.show', compact('entry'));
    }

    public function edit($id)
    {
        $entry = Journal_entry::findOrFail($id);
        return view('modules.data_journalentries.edit', compact('entry'));
    }

}


