<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class ProfileController extends Controller
{
    // Menampilkan form lengkapi profil
    public function formLengkapiProfil()
    {
        $user = Auth::user();
        return view('lengkapi_profil', compact('user'));
    }

    // Menyimpan data profil setelah pengguna baru login
    public function simpanProfil(Request $request)
    {
        $user = Auth::user();

        // Validasi input dari pengguna
        $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'no_hp' => 'required',
            'password_baru' => 'required|min:8',
            'password_confirmation' => 'required|same:password_baru',
        ]);

        // Simpan data yang diisi pengguna
        $user->email = $request->email;
        $user->no_hp = $request->no_hp;
        $user->password = Hash::make($request->password_baru); // password yang benar diisi ke kolom 'password'
        $user->is_profile_complete = true;

        $user->save();

        // Redirect sesuai role
        if ($user->role === 'sdm') {
            return redirect('/dashboard-sdm')->with('success', 'Profil berhasil dilengkapi.');
        }

        return redirect('/dashboard')->with('success', 'Profil berhasil dilengkapi.');
    }
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'no_hp' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'password' => 'nullable|string|min:8|confirmed',
            'current_password' => 'nullable|string',
        ]);

        // Ganti password hanya jika diisi
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->with('error', 'Password lama tidak sesuai.');
            }
            $user->password = Hash::make($request->password);
        }

        $user->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
