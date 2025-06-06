<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        // Contoh:
        // $config = Config::all();
        return view('admin.data_setting.settings' /*, compact('config') */);
    }
}
