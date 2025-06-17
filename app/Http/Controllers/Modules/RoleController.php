<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class RoleController extends Controller
{
    public function index()
    {
        $data_user = User::all();
        return view('modules.data_user.user', compact('data_user'));
    }

    public function destroy($id)
    {
        $role = User::findOrFail($id);
        $role->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

}
