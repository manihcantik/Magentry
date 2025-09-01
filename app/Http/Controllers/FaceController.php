<?php

// app/Http/Controllers/FaceController.php

namespace App\Http\Controllers;

use App\Models\UserFace; // ✅ Pastikan model ini ada
use Illuminate\Http\Request;
use Illuminate\Support\Str; // ✅ Tambahkan ini untuk Str::slug

class FaceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_faces,email',
            'photo_data' => 'required|string', // base64 dari kamera
        ]);

        // Ambil data base64 dari input tersembunyi
        $dataUrl = $request->photo_data;
        $encodedImage = explode(',', $dataUrl)[1]; // Hapus prefix "data:image/jpeg;base64,"
        $decodedImage = base64_decode($encodedImage);

        // Buat nama file dari nama user
        $filename = Str::slug($request->name) . '.jpg';
        $filePath = 'photos/' . $filename;

        // Simpan ke folder public/photos
        file_put_contents(public_path($filePath), $decodedImage);

        // Simpan ke database
        UserFace::create([
            'name' => $request->name,
            'email' => $request->email,
            'photo' => $filename,
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('user_faces.index')->with('success', 'Wajah berhasil didaftarkan!');
    }
    // app/Http/Controllers/FaceController.php

public function create()
{
    return view('face.create'); // view: resources/views/face/create.blade.php
}

public function index()
{
    $faces = UserFace::all(); // atau Face::with('user')->get()
    return view('face.index', compact('faces'));
}
}