<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    // Menampilkan daftar user
    public function index()
    {
        $users = User::orderBy('nama')->get();
        return view('user.index', compact('users'));
    }

    // Tampilkan form create user
    public function create()
    {
        // daftar divisi untuk dropdown
        $divisiList = [
            'Arsip',
            'HSSE',
            'KBL',
            'Keuangan',
            'Komersial',
            'SDM (Sumber Daya Manusia)',
            'Sistem Informasi & Utilitas',
            'Admin',
            'Lainnya...'
        ];

        return view('user.create', compact('divisiList'));
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'       => 'required|string|max:255|unique:users,user_id',
            'nama'          => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'role'          => 'required|in:peserta,sdm',
            'divisi'        => 'required|in:Arsip,HSSE,KBL,Keuangan,Komersial,SDM (Sumber Daya Manusia),Sistem Informasi & Utilitas,Admin,Lainnya...',
            'email'         => 'nullable|email|unique:users,email',
            'no_hp'         => 'nullable|string|max:20',
        ]);

        User::create([
            'user_id'            => $validated['user_id'],
            'nama'               => $validated['nama'],
            'tanggal_lahir'      => $validated['tanggal_lahir'],
            'role'               => $validated['role'],
            'divisi'             => $validated['divisi'],
            'email'              => $request->input('email'),
            'no_hp'               => $request->input('no_hp'),
            'password'           => Hash::make('password123'),
            'is_profile_complete'=> false,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
    }

    // Tampilkan form edit user
    public function edit($id)
    {
        $user = User::findOrFail($id);

        $divisiList = [
            'Arsip',
            'HSSE',
            'KBL',
            'Keuangan',
            'Komersial',
            'SDM (Sumber Daya Manusia)',
            'Sistem Informasi & Utilitas',
            'Admin',
            'Lainnya...'
        ];

        return view('user.edit', compact('user', 'divisiList'));
    }

    // Simpan hasil edit user
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'   => 'required',
            'email'  => 'required|email|unique:users,email,' . $id,
            'no_hp'  => 'nullable|string|max:20',
            'role'   => 'required|in:peserta,sdm',
            'divisi' => 'required|in:Arsip,HSSE,KBL,Keuangan,Komersial,SDM (Sumber Daya Manusia),Sistem Informasi & Utilitas,Admin,Lainnya...',
        ]);

        $user = User::findOrFail($id);
        $user->update($request->only('nama', 'email', 'no_hp', 'role', 'divisi'));

        return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui.');
    }

    // Hapus user
    public function destroy($id)
    {
        User::destroy($id);
        return back()->with('success', 'User berhasil dihapus.');
    }

    // Reset password user
    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $user->password = Hash::make('password123');
        $user->save();

        return back()->with('success', 'Password berhasil direset ke "password123".');
    }
}
