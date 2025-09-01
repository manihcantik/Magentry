<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;

class KontakController extends Controller
{
    /**
     * Tampilkan form hubungi kami (untuk pengguna)
     */
    public function form()
    {
        return view('hubungi_kami');
    }

    /**
     * Proses pengiriman pesan dari pengguna
     */
    public function kirim(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'pesan' => 'required|string',
        ]);

        Kontak::create($request->only(['nama', 'email', 'pesan']));

        return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }

    /**
     * Tampilkan daftar semua pesan kontak (untuk admin/SDM)
     */
    public function index()
    {
        $kontaks = Kontak::orderBy('sudah_ditanggapi', 'asc')
                       ->orderBy('created_at', 'desc')
                       ->paginate(10);

        return view('kontak', compact('kontaks'));
    }

    /**
     * Tandai pesan sebagai sudah dikerjakan
     */
    public function tandai($id)
    {
        $kontak = Kontak::find($id);

        if (!$kontak) {
            return redirect()->route('kontak.index')->with('error', 'Pesan tidak ditemukan.');
        }

        $kontak->update(['sudah_ditanggapi' => true]);

        return redirect()->route('kontak.index')->with('success', 'Pesan berhasil ditandai sebagai sudah dikerjakan.');
    }

    /**
     * Batalkan status "sudah dikerjakan"
     */
    public function batalTandai($id)
    {
        $kontak = Kontak::find($id);

        if (!$kontak) {
            return redirect()->route('kontak.index')->with('error', 'Pesan tidak ditemukan.');
        }

        $kontak->update(['sudah_ditanggapi' => false]);

        return redirect()->route('kontak.index')->with('success', 'Status berhasil dibatalkan.');
    }

    /**
     * Hapus pesan kontak (untuk admin/SDM)
     */
    public function destroy($id)
    {
        $kontak = Kontak::find($id);

        if (!$kontak) {
            return redirect()->route('kontak.index')->with('error', 'Pesan tidak ditemukan.');
        }

        $kontak->delete();

        return redirect()->route('kontak.index')->with('success', 'Pesan kontak berhasil dihapus.');
    }
}