<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;


class ProjectController extends Controller
{
    public function index()
    {
    $projects = Project::with('budgets')->orderBy('created_at', 'desc')->paginate(10);
        return view('modules.data_project.projects', compact('projects'));
    }

    public function create()
    {
        return view('modules.data_project.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'status' => 'required|string|in:ongoing,pending,completed,cancelled',
        ]);
        $role = auth()->user()->role->name;
        Project::create($request->only(['name', 'start_date', 'end_date', 'description', 'status']));

        return redirect()->route($role . '.projects.index')->with('success', 'Project berhasil ditambahkan.');
    }
    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $url = asset('uploads/' . $filename);

            // CKEditor requires a JSON response with 'uploaded' and 'url'
            return response()->json([
                'uploaded' => 1,
                'fileName' => $filename,
                'url' => $url,
            ]);
        }

        return response()->json([
            'uploaded' => 0,
            'error' => ['message' => 'Upload failed']
        ]);
    }


    public function show($id)
    {
        $project = Project::findOrFail($id);
        return view('modules.data_project.show', compact('project'));
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('modules.data_project.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'status' => 'required|string|in:ongoing,pending,completed,cancelled',
        ]);

        $project = Project::findOrFail($id);
        $role = auth()->user()->role->name;
        $project->update($request->only(['name', 'start_date', 'end_date', 'description', 'status']));

        return redirect()->route($role . '.projects.index')->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        $role = auth()->user()->role->name;
        return redirect()->route($role . '.projects.index')->with('success', 'Project berhasil dihapus.');
    }
}
