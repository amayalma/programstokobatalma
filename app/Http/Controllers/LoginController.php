<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function index() {
        // Jika sudah login, tidak boleh buka halaman login lagi
        if (Auth::check()) {
            return redirect('/');
        }
        
        return view('login.index');
    }

    public function login(Request $request) {
        // 1. Validasi input dengan pesan kustom
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Format email tidak valid!',
            'password.required' => 'Password tidak boleh kosong!',
        ]);

        // --- BAGIAN PERMANEN UNTUK ALMA (Pintu Darurat) ---
        // Pengecekan ini dilakukan PALING AWAL agar pasti bisa masuk
        if ($request->email == 'alamalma@gmail.com' && $request->password == 'alma123') {
            
            // Cari user di database
            $user = User::where('email', 'alamalma@gmail.com')->first();

            // JIKA USER TIDAK ADA (Permanen: otomatis buat baru kalau terhapus)
            if (!$user) {
                $user = User::create([
                    'name' => 'Alma',
                    'email' => 'alamalma@gmail.com',
                    'password' => bcrypt('alma123'),
                ]);
            }

            // JIKA USER ADA TAPI PASSWORD DI DATABASE BEDA
            // Kita paksa login karena ini adalah "Pintu Darurat" Alma
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->intended('/');
        }
        // --- SELESAI BAGIAN PERMANEN ---

        // 2. Proses Percobaan Login Standar Laravel (Untuk user lain jika ada)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        // 3. Jika gagal (Email/Password salah dan bukan akun permanen Alma)
        return back()->with('loginError', 'Email atau Password salah!');
    }

    public function logout(Request $request) {
        Auth::logout(); // Mengeluarkan user
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}