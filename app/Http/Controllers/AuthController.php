<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Sudah login? Tidak perlu lihat halaman masuk lagi.
        if (Auth::check()) {
            return redirect($this->homeFor(Auth::user()));
        }

        return view('pages.auth.login');
    }

    /** Tujuan setelah login: admin ke panel admin, pelanggan ke beranda toko. */
    private function homeFor(User $user): string
    {
        return $user->role === 'admin' ? route('admin.dashboard') : route('home');
    }

    /**
     * Memproses Login Nyata dari Database
     */
    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // ADMIN -> panel admin. PELANGGAN -> halaman yang tadi dituju (mis. checkout), atau beranda.
            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('home'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->with('error', 'Email atau password yang Anda masukkan salah.')->withInput();
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect($this->homeFor(Auth::user()));
        }

        return view('pages.auth.register');
    }

    /**
     * Memproses Pendaftaran Pelanggan Baru ke Database
     */
    public function processRegister(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'phone'    => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'role'     => 'customer',
            'password' => Hash::make($request->password),
        ]);

        // Otomatis login setelah register
        Auth::login($user);

        // Kalau keranjang sudah berisi, langsung lanjut checkout. Kalau belum, ke beranda.
        $tujuan = \App\Models\Cart::current()->itemCount() > 0 ? route('checkout.index') : route('home');

        return redirect()->intended($tujuan)->with('success', 'Akun berhasil dibuat! Selamat datang di Percanesia.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar.');
    }
}