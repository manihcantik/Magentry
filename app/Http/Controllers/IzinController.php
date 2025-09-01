<?php

namespace App\Http\Controllers;

use App\Models\Izin;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class IzinController extends Controller
{
    /**
     * Tampilkan daftar izin pengguna dengan paginasi dan filter
     */
    public function index(Request $request): View
    {
        $userId = Auth::id();

        // 🔍 Filter status (opsional)
        $status = $request->query('status');

        // 🔥 Query untuk paginasi (yang akan ditampilkan di halaman)
        $query = Izin::where('user_id', $userId);

        if ($status) {
            $query->where('status', $status);
        }

        // 🔽 Sort & Paginasi (10 item per halaman)
        $izinList = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->query());

        // 🔢 Hitung kuota: HANYA dari data yang 'Disetujui' — ambil SEMUA data (tanpa paginasi)
        $semuaIzin = Izin::where('user_id', $userId)->get(); // ambil semua untuk hitung kuota
        $izinDisetujui = $semuaIzin->where('status', 'Disetujui');

        $totalCutiTahunan = $izinDisetujui
            ->where('jenis_izin', 'cuti_tahunan')
            ->sum(fn($item) => $this->hitungHari($item->tanggal_mulai, $item->tanggal_selesai));

        $totalIzinPribadi = $izinDisetujui
            ->where('jenis_izin', 'izin_pribadi')
            ->sum(fn($item) => $this->hitungHari($item->tanggal_mulai, $item->tanggal_selesai));

        $totalIzinSakit = $izinDisetujui
            ->where('jenis_izin', 'sakit')
            ->sum(fn($item) => $this->hitungHari($item->tanggal_mulai, $item->tanggal_selesai));

        // 📊 Kuota izin
        $kuota = [
            'cuti_tahunan'  => ['total' => 12, 'used' => $totalCutiTahunan],
            'izin_pribadi'  => ['total' => 6,  'used' => $totalIzinPribadi],
            'sakit'         => ['total' => null, 'used' => $totalIzinSakit], // Tidak ada batas
        ];

        return view('izin.index', compact('kuota', 'izinList'));
    }

    /**
     * Tampilkan form pengajuan izin
     */
    public function create(): View
    {
        return view('izin.create');
    }

    /**
     * Simpan pengajuan izin
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_izin'      => 'required|in:sakit,izin_pribadi,cuti_tahunan',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan'          => 'required|string|max:500',
        ]);

        $userId = Auth::id();

        // Cek: apakah sudah ada pengajuan serupa yang masih menunggu?
        $exists = Izin::where('user_id', $userId)
            ->where('jenis_izin', $data['jenis_izin'])
            ->where('tanggal_mulai', $data['tanggal_mulai'])
            ->where('tanggal_selesai', $data['tanggal_selesai'])
            ->where('status', 'menunggu')
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah mengajukan izin yang sama dan masih menunggu persetujuan.');
        }

        // Simpan pengajuan baru
        Izin::create([
            'user_id'         => $userId,
            'jenis_izin'      => $data['jenis_izin'],
            'tanggal_mulai'   => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'alasan'          => $data['alasan'],
            'status'          => 'menunggu',
        ]);

        return redirect()->route('izin.index')->with('success', 'Pengajuan izin berhasil dikirim! Kami akan segera memprosesnya.');
    }

    /**
     * Hitung jumlah hari izin (inklusif)
     */
    private function hitungHari($mulai, $selesai): int
    {
        $start = new \DateTime($mulai);
        $end = new \DateTime($selesai);
        $interval = $start->diff($end);
        return $interval->days + 1; // +1 karena termasuk hari pertama & terakhir
    }

    /**
     * Tampilkan daftar pengajuan izin untuk persetujuan (hanya untuk SDM/Admin)
     */
    public function persetujuan()
    {
        $izins = Izin::where('status', 'menunggu')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('izin.persetujuan', compact('izins'));
    }

    /**
     * Setujui pengajuan izin
     */
    public function approve(Izin $izin)
    {
        $izin->status = 'Disetujui';
        $izin->save();

        return redirect()->route('izin.persetujuan')->with('success', 'Izin berhasil disetujui.');
    }

    /**
     * Tolak pengajuan izin
     */
    public function reject(Izin $izin)
    {
        $izin->status = 'Ditolak';
        $izin->save();

        return redirect()->route('izin.persetujuan')->with('success', 'Izin berhasil ditolak.');
    }

    /**
     * Tampilkan detail izin
     */
    public function show(Izin $izin)
    {
        return view('izin.detail', compact('izin'));
    }

    /**
     * Daftar izin aktif bulan ini dan yang ditolak
     */
    public function daftar()
    {
        $now = now();
        $bulanIni = $now->month;
        $tahunIni = $now->year;

        // Ambil izin yang aktif di bulan ini (status disetujui dan tanggalnya dalam bulan ini)
        $izinAktifBulanIni = Izin::whereMonth('tanggal_mulai', $bulanIni)
            ->whereYear('tanggal_mulai', $tahunIni)
            ->where('status', 'Disetujui')
            ->get();

        // Ambil izin yang ditolak
        $permohonanDitolak = Izin::where('status', 'Ditolak')
            ->with('user')
            ->latest()
            ->get();

        return view('izin.daftar', compact('izinAktifBulanIni', 'permohonanDitolak'));
    }

    /**
     * Batalkan pengajuan izin (hapus jika status menunggu)
     */
    public function destroy(Izin $izin)
    {
        // Pastikan izin milik user
        if ($izin->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses izin ini.');
        }

        // Hanya izin dengan status "menunggu" yang bisa dibatalkan
        if ($izin->status !== 'menunggu') {
            return back()->with('error', 'Hanya pengajuan dengan status "menunggu" yang bisa dibatalkan.');
        }

        $izin->delete();

        return back()->with('success', 'Pengajuan izin berhasil dibatalkan.');
    }
    public function edit(Izin $izin)
{
    // Pastikan user yang login adalah pemilik izin
    if ($izin->user_id !== Auth::id()) {
        abort(403, 'Anda tidak berhak mengakses izin ini.');
    }

    // Hanya izin dengan status "menunggu" yang bisa diedit
    if ($izin->status !== 'menunggu') {
        return back()->with('error', 'Pengajuan yang sudah diproses tidak bisa diedit.');
    }

    return view('izin.edit', compact('izin'));
}
public function update(Request $request, Izin $izin)
    {
        // 🔒 Cek: apakah izin milik user yang login?
        if ($izin->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengedit pengajuan ini.');
        }

        // 🔒 Cek: hanya izin dengan status "menunggu" yang bisa diedit
        if ($izin->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak bisa diedit.');
        }

        // ✅ Validasi input
        $data = $request->validate([
            'jenis_izin'      => 'required|in:sakit,izin_pribadi,cuti_tahunan',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan'          => 'required|string|max:500',
        ]);

        // 🔁 Cek: apakah sudah ada pengajuan serupa yang masih menunggu?
        $exists = Izin::where('user_id', Auth::id())
            ->where('id', '!=', $izin->id) // kecualikan izin ini
            ->where('jenis_izin', $data['jenis_izin'])
            ->where('tanggal_mulai', $data['tanggal_mulai'])
            ->where('tanggal_selesai', $data['tanggal_selesai'])
            ->where('status', 'menunggu')
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah mengajukan izin yang sama dan masih menunggu persetujuan.');
        }

        // ✅ Update data izin
        $izin->update($data);

        // 🎉 Redirect dengan pesan sukses
        return redirect()->route('izin.index')->with('success', 'Pengajuan izin berhasil diperbarui!');
    }
}