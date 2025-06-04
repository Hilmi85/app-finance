<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        // Anda bisa memuat data Role di sini jika tersedia.
        // Contoh: $roles = Role::all();
        // return view('admin.roles', compact('roles'));

        return view('admin.roles'); // Mengarahkan ke roles.blade.php
    }
}
