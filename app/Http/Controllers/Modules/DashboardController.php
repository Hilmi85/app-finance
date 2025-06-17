<?php
namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('modules.dashboard');
    }
}
