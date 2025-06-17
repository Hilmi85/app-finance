<?php
namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        // Contoh:
        // $config = Config::all();
        return view('modules.data_setting.settings' /*, compact('config') */);
    }
}
