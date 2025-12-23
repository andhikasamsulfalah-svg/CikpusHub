<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // ============================
    // TAMPILAN LOGIN
    // ============================
    public function showLogin()
    {
        // Jika sudah login, redirect berdasarkan role
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('pengaduan.create');
        }
        
        return view('auth.login');
    }

    // ============================
    // PROSES LOGIN
    // ============================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $request->session()->regenerate();

            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // Role 'user' (sebelumnya 'masyarakat')
            return redirect()->route('pengaduan.create');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah!'
        ]);
    }

    // ============================
    // TAMPILAN REGISTER
    // ============================
    public function showRegister()
    {
        // Jika sudah login, redirect
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('pengaduan.create');
        }
        
        return view('auth.register');
    }

    // ============================
    // PROSES REGISTER USER BIASA
    // ============================
    public function register(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6|confirmed',
            'telepon'      => 'nullable|string|max:15',
            'alamat'       => 'nullable|string|max:500',
        ]);

        // Buat user baru dengan role 'user' (bukan 'masyarakat')
        $user = User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email,
            'password'     => bcrypt($request->password),
            'telepon'      => $request->telepon,
            'alamat'       => $request->alamat,
            'role'         => 'user',  // 🔥 UBAH 'masyarakat' → 'user'
        ]);

        // Auto login setelah register (optional, sesuai preferensi)
        Auth::login($user);

        // Redirect ke halaman pengaduan
        return redirect()->route('pengaduan.create')->with('success', 'Registrasi berhasil!');
    }

    // ============================
    // LOGOUT
    // ============================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah logout.');
    }
}