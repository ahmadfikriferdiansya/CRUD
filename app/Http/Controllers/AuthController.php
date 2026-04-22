<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin() {
        return view('auth.login');
    }

    // Memproses data login
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cek apakah credentials benar
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        // Logic Menarik: Auto-Add User (Hanya jika kamu ingin sistem pendaftaran instan saat login)
        // Jika email belum terdaftar sama sekali, kita buatkan akun secara otomatis
        $userExists = User::where('email', $request->email)->first();
        if (!$userExists) {
            $user = User::create([
                'name' => explode('@', $request->email)[0], // Ambil nama dari email
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            Auth::login($user);
            return redirect('/dashboard');
        }

        return back()->withErrors(['email' => 'Email atau Password salah.']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
