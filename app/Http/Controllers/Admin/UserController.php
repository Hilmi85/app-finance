<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $data_user = User::all();
        return view('admin.data_user.user', compact('data_user'));
    }

    public function destroy($id)
    {
        $role = User::findOrFail($id);
        $role->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

    public function create()
    {
        $roles = Role::all(); 
        return view('admin.data_user.add', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'password' => Hash::make('12345678'),
            'is_active' => true,
        ]);

        return redirect()->route('users.create')->with('success', 'User berhasil ditambahkan.');
    }
}
