<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
    $query = User::query();

    if ($request->has('search') && $request->search != '') {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%');
        });
    }

    $data_user = $query->orderBy('name')->paginate(12);

    return view('modules.data_user.user', compact('data_user'));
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
        return view('modules.data_user.add', compact('roles'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('modules.data_user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_id = $request->role_id;
        $user->is_active = $request->has('is_active');

        if ($request->has('reset_password')) {
            $user->password = bcrypt('12345678');
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function resetStatus()
    {
        User::query()->update(['is_active' => false]);

        return redirect()->back()->with('success', 'Semua user berhasil di-nonaktifkan.');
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
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('users.create')->with('success', 'User berhasil ditambahkan.');
    }
    public function download()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }
}
