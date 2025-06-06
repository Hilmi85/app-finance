<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\Account; // nanti bisa dipakai kalau sudah ada model

class AccountController extends Controller
{
    public function index()
    {
        // $accounts = Account::all();
        return view('admin.data_account.accounts');
    }
}
