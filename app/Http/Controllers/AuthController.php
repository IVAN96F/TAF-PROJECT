<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. Tampilkan Form Login
    public function showLogin() {
        return view('auth.login');
    }

    // 2. Proses Login
    public function login(Request $request) {
        $input = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($input)) {
            $request->session()->regenerate();

            // Cek Role: Kalau Admin lempar ke Dashboard
            if(Auth::user()->role == 'admin') {
                return redirect('/admin');
            }
            // Kalau User biasa, lempar ke Home
            return redirect('/');
        }

        return back()->withErrors(['email' => 'Email atau Password salah!']);
    }

    // 3. Tampilkan Form Register
    public function showRegister() {
        return view('auth.register');
    }

    // 4. Proses Register
    public function register(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed' // Wajib ada password_confirmation di form
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user' // Default jadi User biasa
        ]);

        return redirect('/login')->with('success', 'Berhasil daftar! Silakan Login.');
    }

    // 5. Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}