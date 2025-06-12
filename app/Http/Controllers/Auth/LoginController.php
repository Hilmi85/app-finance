<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 use App\Models\AuditLog;

class LoginController extends Controller
{
    public function index() {
        return view('auth.login');
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'login',
                'table_name' => 'users',
                'record_id' => $user->id,
                'changes' => json_encode(['ip' => $request->ip()]),
                'created_at' => now(),
            ]);

            if ($user->role_id == 1) {
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->role_id == 2) {
                return redirect()->intended('/staff/dashboard');
            } else {
                Auth::logout();
                return back()->withErrors(['email' => 'Role tidak dikenal']);
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'logout',
                'table_name' => 'users',
                'record_id' => $user->id,
                'changes' => json_encode(['ip' => $request->ip()]),
                'created_at' => now(),
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
