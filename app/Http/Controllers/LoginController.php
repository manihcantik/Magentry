<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Carbon\Carbon;

class LoginController extends Controller
{
    // Batasi percobaan: maksimal 3 kali dalam 1 menit
    private const MAX_LOGIN_ATTEMPTS = 3;
    private const LOCKOUT_SECONDS = 60;

    /**
     * Tampilkan form login
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Proses login dengan pembatasan 3 kali gagal
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        // Buat throttle key: gabungan lowercase login + IP
        $throttleKey = Str::lower($request->login) . '|' . $request->ip();

        // Cek apakah sudah terlalu banyak percobaan
        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'too_many_attempts' => "Terlalu banyak percobaan login. Silakan coba lagi dalam $seconds detik."
            ]);
        }

        $login = $request->login;
        $password = $request->password;

        // === 1. Coba login pengguna lama (email + password) ===
        $user = User::where('email', $login)->first();

        if ($user && $user->is_profile_complete) {
            if (Hash::check($password, $user->password)) {
                RateLimiter::clear($throttleKey); // Reset percobaan jika berhasil
                Auth::login($user);

                if ($user->role === 'sdm') {
                    return redirect('/dashboard-sdm');
                }
                return redirect('/dashboard');
            }
        }

        // === 2. Coba login pengguna baru (user_id + tanggal_lahir) ===
        $user = User::where('user_id', $login)->first();

        if ($user && !$user->is_profile_complete) {
            $tanggalPassword = Carbon::parse($user->tanggal_lahir)->format('Y-m-d');
            if ($password === $tanggalPassword) {
                RateLimiter::clear($throttleKey); // Reset jika berhasil
                Auth::login($user);
                return redirect()->route('profil.lengkapi');
            }
        }

        // === Gagal login → tambah hit ===
        RateLimiter::hit($throttleKey, self::LOCKOUT_SECONDS);

        $attemptsLeft = self::MAX_LOGIN_ATTEMPTS - RateLimiter::attempts($throttleKey);

        // Kirim pesan error + sisa percobaan
        return back()
            ->withInput($request->only('login'))
            ->withErrors([
                'login' => 'Email/ID atau password salah.',
            ])
            ->with('login_attempts_left', max(0, $attemptsLeft));
    }
}