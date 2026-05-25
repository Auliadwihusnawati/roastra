<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Exception;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman register.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi user baru.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pelanggan', // Default role
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Dashboard - redirect berdasarkan role.
     */
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $totalPengguna = User::where('role', 'pelanggan')->count();
            $totalProduk = \App\Models\Product::count();
            $pesananBaru = \App\Models\Order::where('status', 'pending')->count();
            $pendapatan = \App\Models\Order::where('status', 'selesai')->sum('total_price');

            return view('dashboard.admin', compact('user', 'totalPengguna', 'totalProduk', 'pesananBaru', 'pendapatan'));
        }

        if ($user->role === 'kurir') {
            return redirect()->route('courier.dashboard');
        }

        return view('dashboard.pelanggan', compact('user'));
    }

    /**
     * Redirect ke Google Sign-In.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle callback dari Google.
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Cari user berdasarkan google_id atau email
            $user = User::where('google_id', $googleUser->getId())->first();
            
            if (!$user) {
                // Cari berdasarkan email terlebih dahulu jika belum terhubung
                $user = User::where('email', $googleUser->getEmail())->first();
                
                if ($user) {
                    // Update user yang sudah ada dengan google_id baru
                    $user->update([
                        'google_id' => $googleUser->getId(),
                    ]);
                } else {
                    // Buat user baru jika belum terdaftar
                    $user = User::create([
                        'name' => $googleUser->getName(),
                        'email' => $googleUser->getEmail(),
                        'google_id' => $googleUser->getId(),
                        'password' => Hash::make(Str::random(24)), // Random password secure
                        'role' => 'pelanggan',
                    ]);
                }
            }
            
            Auth::login($user);
            
            return redirect()->route('dashboard');
            
        } catch (Exception $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal masuk dengan akun Google Anda: ' . $e->getMessage(),
            ]);
        }
    }
}
