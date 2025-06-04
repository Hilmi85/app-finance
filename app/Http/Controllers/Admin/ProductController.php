<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Nanti bisa diganti dengan ambil data dari model Product
        // Contoh: $products = Product::all();
        // return view('admin.products', compact('products'));

        return view('admin.products');
    }
}
