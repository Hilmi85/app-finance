<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Budget;
use App\Models\Project;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Budget::with('project')->paginate(15);

        return view('modules.data_budget.budgets', compact('budgets'));
    }

    public function create()
    {
        $projects = Project::all();
        return view('modules.data_budget.create', compact('projects'));
    }

    public function edit($id)
    {
        $budget = Budget::findOrFail($id);
        $projects = Project::all();
        return view('modules.data_budget.edit', compact('budget', 'projects'));
    }


    public function show($id)
    {
        $budget = Project::findOrFail($id);
        // $budget->load('product');
        return view('modules.data_budget.show', compact('budget'));
    }

}
