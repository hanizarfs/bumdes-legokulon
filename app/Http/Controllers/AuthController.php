<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Login
    public function login(Request $request)
    {

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
        ], [
            'password.min' => 'Password harus memiliki minimal 8 karakter!'
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $role = $user->role->role;

            // Redirect berdasarkan role
            switch ($role) {

                case 'Admin':
                    return redirect()->route('admin.dashboard')->with('success', 'Berhasil login!');
                default:
                    Auth::logout();
                    return redirect()->route('login')->withErrors(['loginError' => 'Role tidak valid!']);
            }
        }

        return back()->withErrors(['loginError' => 'Email atau password salah!']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }
}
