<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\ProjectRequest;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectRequestController extends Controller
{
    public function index()
    {
        $requests = ProjectRequest::with(['vendor', 'user', 'approver'])->latest()->get();
        return view('modules.data_request.requests', compact('requests'));
    }

    public function create()
    {
        $vendors = Partner::all();
        $users = User::all(); // Jika form memungkinkan pemilihan user
        return view('modules.data_request.create', compact('vendors', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'vendor_id' => 'required|exists:partners,id',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $requestData = [
            'title'        => $validated['title'],
            'description'  => $validated['description'] ?? null,
            'vendor_id'    => $validated['vendor_id'],
            'user_id'      => $validated['user_id'],
            'status'       => $validated['status'],
        ];

        if ($validated['status'] === 'approved') {
            $requestData['approved_by'] = auth()->id();
            $requestData['approved_at'] = now();
        }

        ProjectRequest::create($requestData);
        $role = auth()->user()->role->name; // pastikan role->name, bukan objek langsung
        return redirect()->route($role . '.requests.index')->with('success', 'Request berhasil ditambahkan.');
    }

    public function show($id)
    {
        $requestData = ProjectRequest::with(['vendor', 'user', 'approver'])->findOrFail($id);
        return view('modules.data_request.show', compact('requestData'));
    }

    public function edit($id)
    {
        $requestData = ProjectRequest::findOrFail($id);
        $vendors = Partner::all();
        $users = User::all();

        return view('modules.data_request.edit', compact('requestData', 'vendors', 'users'));
    }

    public function update(Request $request, $id)
    {
        $requestData = ProjectRequest::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'vendor_id' => 'required|exists:partners,id',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $requestData->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'vendor_id' => $validated['vendor_id'],
            'user_id' => $validated['user_id'],
            'status' => $validated['status'],
            'approved_by' => $validated['status'] === 'approved' ? auth()->id() : null,
            'approved_at' => $validated['status'] === 'approved' ? now() : null,
        ]);

        return redirect()->route('modules.data_request.requests')->with('success', 'Request berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $requestData = ProjectRequest::findOrFail($id);
        $requestData->delete();

        return redirect()->route('modules.data_request.requests')->with('success', 'Request berhasil dihapus.');
    }
}
