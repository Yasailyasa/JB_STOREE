<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

// Controller untuk menangani autentikasi user (login/logout)
class AuthController extends Controller
{
    // Method untuk menampilkan halaman form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Method untuk memproses login user
    public function login(Request $request)
    {
        // Validasi input email dan password
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Mencoba autentikasi dengan credentials yang diberikan
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // Jika berhasil login, redirect berdasarkan role
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard')->with('success', 'Selamat datang kembali, Admin!');
            } else {
                return redirect()->intended('/dashboard')->with('success', 'Selamat datang kembali!');
            }
        }

        // Jika gagal login, kembali ke form dengan pesan error
        return back()->with('error', 'Email atau password salah.')->onlyInput('email');
    }

    // Method untuk memproses logout user
    public function logout(Request $request)
    {
        // Logout user dari session
        Auth::logout();
        // Invalidate session untuk keamanan
        $request->session()->invalidate();
        // Regenerate token CSRF
        $request->session()->regenerateToken();
        // Redirect ke halaman login
        return redirect('/login');
    }}
