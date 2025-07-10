<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Budget;
use App\Models\Project;
use App\Models\ProjectRequest;
use Illuminate\Support\Facades\Auth;

class BudgetExternalController extends Controller
{
public function index(Request $request)
{
    $perPageInternal = $request->input('perPage_internal', 10);
    $sortByInternal = $request->input('sortBy_internal', 'created_at');
    $sortOrderInternal = $request->input('sortOrder_internal', 'desc');

    $perPageClient = $request->input('perPage_client', 10);
    $sortByClient = $request->input('sortBy_client', 'created_at');
    $sortOrderClient = $request->input('sortOrder_client', 'desc');

    $internalBudgets = Budget::with(['project', 'creator', 'approver'])
        ->where('type', 'project')
        ->whereHas('project')
        ->orderBy($sortByInternal, $sortOrderInternal)
        ->paginate($perPageInternal, ['*'], 'internal_page')
        ->appends($request->all());

    $clientBudgets = Budget::with(['projectRequest', 'creator', 'approver'])
        ->where('type', 'project_request')
        ->whereHas('projectRequest')
        ->orderBy($sortByClient, $sortOrderClient)
        ->paginate($perPageClient, ['*'], 'client_page')
        ->appends($request->all());

    return view('modules.data_budget.budgets_external', compact('internalBudgets', 'clientBudgets'));
}


public function create()
{
    $clientProjectModels = ProjectRequest::with('payables', 'budgets')
        ->where('status', 'approved')
        ->get();
    $clientProjects = $clientProjectModels->map(function ($project) {
        return [
            'id' => $project->id,
            'title' => $project->title,
            'remaining_budget' => $project->remainingBudget(),
        ];
    });

    $internalProjects = Project::where('status', 'approved')->get();

    return view('modules.data_budget.create', compact('internalProjects', 'clientProjects', 'clientProjectModels'));
}



    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:project,project_request',
            'project_id' => 'nullable|exists:projects,id',
            'project_request_id' => 'nullable|exists:project_requests,id',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);
        if ($validated['type'] === 'project_request') {
            $projectRequest = \App\Models\ProjectRequest::with('payables', 'budgets')->findOrFail($validated['project_request_id']);
            $remaining = $projectRequest->remainingBudget();

            if ($validated['amount'] > $remaining) {
                return redirect()->back()->withInput()->withErrors([
                    'amount' => 'Jumlah melebihi saldo tersedia. Sisa saldo: Rp' . number_format($remaining, 0, ',', '.'),
                ]);
            }
        }

        $budget = new Budget();
        $budget->type = $validated['type'];
        $budget->project_id = $validated['type'] === 'project' ? $validated['project_id'] : null;
        $budget->project_request_id = $validated['type'] === 'project_request' ? $validated['project_request_id'] : null;
        $budget->title = $validated['title'];
        $budget->amount = $validated['amount'];
        $budget->status = 'pending';
        $budget->created_by = auth()->user()->id;
        $budget->save();

        return redirect()->route(auth()->user()->role->name . '.budgets.index')
            ->with('success', 'Budget berhasil dibuat dan menunggu persetujuan.');
    }

    public function show($id)
    {
        $budget = Budget::with(['project', 'creator', 'approver'])->findOrFail($id);
        return view('modules.data_budget.show', compact('budget'));
    }
public function edit($id)
{
    $budget = Budget::findOrFail($id);
    $internalProjects = Project::where('status', 'approved')->get();
    $clientProjects = ProjectRequest::where('status', 'approved')->get();

    return view('modules.data_budget.edit', compact('budget', 'internalProjects', 'clientProjects'));
}
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'type' => 'required|in:project,project_request',
        'project_id' => 'nullable|exists:projects,id',
        'project_request_id' => 'nullable|exists:project_requests,id',
        'title' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0',
        'status' => 'nullable|in:pending,approved,rejected',
    ]);

    $budget = Budget::findOrFail($id);
    $budget->type = $validated['type'];
    $budget->project_id = $validated['type'] === 'project' ? $validated['project_id'] : null;
    $budget->project_request_id = $validated['type'] === 'project_request' ? $validated['project_request_id'] : null;
    $budget->title = $validated['title'];
    $budget->amount = $validated['amount'];
    
    if (auth()->user()->role->name === 'admin' && isset($validated['status'])) {
        $budget->status = $validated['status'];
    }
    
    $budget->save();
    return redirect()->route(auth()->user()->role->name . '.budgets.index')
        ->with('success', 'Budget berhasil diperbarui.');
}


public function approve($id)
{
    // dd(request()->all());
     unset($budget->approve_by);
    $budget = Budget::findOrFail($id);
    $budget->status = 'approved';
    // $budget->approve_by = Auth::id();
    $budget->approve_by = Auth::user()->id;
    $budget->save();
    $role = Auth::user()->role->name;

    if ($budget->type === 'project_request') {
        $projectRequest = $budget->projectRequest;

                if (!$projectRequest) {
            dd('projectRequest NOT FOUND');
        }
        
        $remaining = $projectRequest->totalPaid() - $projectRequest->totalBudgetUsed();
        $projectRequest->remaining_budget = $remaining;
        $projectRequest->save();
    }

    return redirect()->route($role . '.budgets.index')->with('success', 'Budget berhasil disetujui.');
    }
        public function destroy($id)
        {
            $budget = Budget::findOrFail($id);
            $budget->delete();
            $role = Auth::user()->role->name;

            return redirect()->route($role . '.budgets.index')->with('success', 'Budget berhasil dihapus.');
        }
    }
