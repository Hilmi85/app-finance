<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\User; // Jika nanti ingin ambil dari database

class UserController extends Controller
{
    public function index()
    {
        // Nanti bisa ditambahkan $users = User::all();
        return view('admin.users');
    }
}
