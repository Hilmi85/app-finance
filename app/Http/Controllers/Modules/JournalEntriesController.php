<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JournalEntry;
use App\Exports\JournalEntriesExport;
use Maatwebsite\Excel\Facades\Excel;

class JournalEntriesController extends Controller
{
    public function index(Request $request)
    {
        $query = JournalEntry::query();

        if ($search = $request->input('search')) {
            $query->where('description', 'like', "%{$search}%")
                ->orWhere('journal_id', 'like', "%{$search}%")
                ->orWhere('account_id', 'like', "%{$search}%");
        }

        $entries = $query->latest()->paginate($request->input('per_page', 10));

        return view('modules.data_journalentries.entries', compact('entries'));
    }

    public function create()
    {
        return view('modules.data_journalentries.create', [
            'entries' => JournalEntry::latest()->get()
        ]);
    }

    public function show($id)
    {
        $entry = JournalEntry::find($id);

        if (!$entry) {
            return redirect()->route('entries.index')->with('error', 'Entry tidak ditemukan.');
        }

        return view('modules.data_journalentries.show', compact('entry'));
    }

    public function edit($id)
    {
        $entry = JournalEntry::findOrFail($id);
        return view('modules.data_journalentries.edit', compact('entry'));
    }

    public function export()
    {
        return Excel::download(new JournalEntriesExport, 'journal_entries.xlsx');
    }
}


