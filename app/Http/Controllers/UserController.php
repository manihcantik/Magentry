<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private $divisiList = [
        'Arsip',
        'HSSE',
        'KBL',
        'Keuangan',
        'Komersial',
        'SDM (Sumber Daya Manusia)',
        'Sistem Informasi & Utilitas',
        'Admin',
        'Lainnya',
    ];

    public function index()
    {
        $users = User::orderBy('nama')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create', ['divisiList' => $this->divisiList]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|unique:users,user_id',
            'nama'           => 'required|string|max:255',
            'tanggal_lahir'  => 'required|date',
            'divisi'         => 'required|string|in:' . implode(',', $this->divisiList),
            'custom_divisi'  => 'nullable|required_if:divisi,Lainnya|string|max:100',
            'email'          => 'required|email|unique:users,email',
            'no_hp'          => 'nullable|string|max:20',
            'password'       => 'required|string|min:6',
            'role'           => 'required|in:peserta,sdm',
        ]);

        $divisi = $request->divisi === 'Lainnya' ? $request->custom_divisi : $request->divisi;

        User::create([
            'user_id'        => $request->user_id,
            'nama'           => $request->nama,
            'tanggal_lahir'  => $request->tanggal_lahir,
            'divisi'         => $divisi,
            'email'          => $request->email,
            'no_hp'          => $request->no_hp,
            'password'       => Hash::make($request->password),
            'password_baru'  => $request->password,
            'role'           => $request->role,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.edit', [
            'user' => $user,
            'divisiList' => $this->divisiList
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama'           => 'required|string|max:255',
            'tanggal_lahir'  => 'required|date',
            'divisi'         => 'required|string|in:' . implode(',', $this->divisiList),
            'custom_divisi'  => 'nullable|required_if:divisi,Lainnya|string|max:100',
            'email'          => 'required|email|unique:users,email,' . $user->id,
            'no_hp'          => 'nullable|string|max:20',
            'role'           => 'required|in:peserta,sdm',
        ]);

        $divisi = $request->divisi === 'Lainnya' ? $request->custom_divisi : $request->divisi;

        $user->update([
            'nama'           => $request->nama,
            'tanggal_lahir'  => $request->tanggal_lahir,
            'divisi'         => $divisi,
            'email'          => $request->email,
            'no_hp'          => $request->no_hp,
            'role'           => $request->role,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus.');
    }
}
