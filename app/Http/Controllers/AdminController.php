<?php

namespace App\Http\Controllers;

//import model product
use App\Models\Product;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Dashboard
    public function index()
    {

        $totalProduk = Product::count();
        $stokHabis = Product::where('stock', 0)->count();
        $totalTransaksi = 0; // Ubah jika ada model transaksi
        $produkTerbaru = Product::latest()->take(5)->get();

        return view('pages.admin.index', compact('totalProduk', 'stokHabis', 'totalTransaksi', 'produkTerbaru'));
    }

    public function produk()
    {
        $user = Auth::user();
        $products = Product::latest()->paginate(10);

        return view('pages.admin.produk.index', compact('user', 'products'));
    }
    public function tes()
    {
        $user = Auth::user();

        return view('pages.admin.produk.tes', compact('user'));
    }

    public function profile()
    {
        $user = Auth::user();

        return view('pages.admin.profile', compact('user'));
    }

    public function editProfile()
    {
        return view('pages.admin.profile-edit');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
