<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;

use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    // Login
    public function showLogin()
    {
        $user = Auth::user();

        return view('pages.auth.login', compact('user'));
    }

    public function produkAll()
    {
        $products = Product::latest()->paginate(9); // atau all() jika tidak ingin pagination
        return view('pages.produk-all', compact('products'));
    }
}
