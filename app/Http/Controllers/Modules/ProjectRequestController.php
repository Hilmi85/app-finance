<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\ProjectRequest;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Payable;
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
        $user = auth()->user();
        $role = $user->role->name;

        if ($role === 'staff') {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'vendor_id' => 'required|exists:partners,id',
            ]);

            $requestData = [
                'title'       => $validated['title'],
                'description' => $validated['description'] ?? null,
                'vendor_id'   => $validated['vendor_id'],
                'user_id'     => $user->id, 
                'status'      => 'pending', 
            ];

        } elseif ($role === 'admin') {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'vendor_id' => 'required|exists:partners,id',
                'user_id' => 'required|exists:users,id',
                'status' => 'required|in:pending,approved,rejected',
            ]);

            $requestData = [
                'title'       => $validated['title'],
                'description' => $validated['description'] ?? null,
                'vendor_id'   => $validated['vendor_id'],
                'user_id'     => $validated['user_id'],
                'status'      => $validated['status'],
            ];

            if ($validated['status'] === 'approved') {
                $requestData['approved_by'] = $user->id;
                $requestData['approved_at'] = now();
            }
        }

        ProjectRequest::create($requestData);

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
        $user = auth()->user();
        $role = $user->role->name;
        if ($role === 'staff') {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'vendor_id' => 'required|exists:partners,id',
            ]);

            $requestData->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'vendor_id' => $validated['vendor_id'],
                'user_id' => $user->id,
                'status' => 'pending',
            ]);
            return redirect()->route($role . '.requests.index')->with('success', 'Request berhasil diperbarui.');
        } elseif ($role === 'admin') {
            return $this->updateAdminRequest($request, $requestData);
        }

        return redirect()->route($role . '.requests.index')->with('success', 'Request berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $role = auth()->user()->role->name;
        $requestData = ProjectRequest::findOrFail($id);
        $requestData->delete();

        return redirect()->route($role . '.requests.index')->with('success', 'Request berhasil dihapus.');
    }

    /**
     * Handle update for admin role.
     */
    protected function updateAdminRequest(Request $request, ProjectRequest $requestData)
    {
        $user = auth()->user();
        $role = $user->role->name;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'vendor_id' => 'required|exists:partners,id',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $updateData = [
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'vendor_id'   => $validated['vendor_id'],
            'user_id'     => $validated['user_id'],
            'status'      => $validated['status'],
        ];

        // Set otomatis jika disetujui
        if ($validated['status'] === 'approved') {
            $updateData['approved_by'] = auth()->user()->id;
            $updateData['approved_at'] = now();
        } else {
            $updateData['approved_by'] = null;
            $updateData['approved_at'] = null;
        }

        $requestData->update($updateData);

        return redirect()->route($role . '.requests.index')->with('success', 'Request berhasil diperbarui.');
    }

public function approve($id)
{
    $request = ProjectRequest::findOrFail($id);

    $request->status = 'approved';
    $request->approved_at = now();
    $request->save();

    Payable::create([
        'partner_id' => $request->vendor_id,
        'project_request_id' => $request->id,
        'invoice_number' => 'INV-' . strtoupper(uniqid()),
        'amount' => $request->estimated_cost ?? 0,
        'due_date' => now()->addDays(30),
        'status' => 'unpaid',
        'created_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Approved and payable created.');
}

}
