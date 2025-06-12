<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Budget; 
use App\Models\Project;   

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Budget::with('project')->paginate(15);

        return view('admin.data_budget.budgets', compact('budgets'));
    }

    public function create()
    {
        $projects = Project::all();
        return view('admin.data_budget.create', compact('projects'));
    }

    public function edit($id)
    {
        $budget = Budget::findOrFail($id);
        $projects = Project::all();
        return view('admin.data_budget.edit', compact('budget', 'projects'));
    }

    public function showBudgets($projectId)
    {
        $project = Project::with('budgets')->findOrFail($projectId);
        return view('admin.data_budget.budgets', compact('project'));
    }
}
