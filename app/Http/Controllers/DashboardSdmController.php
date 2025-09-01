<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use App\Models\Izin;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardSdmController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // 🔹 Fokus ke bulan Agustus 2025
        $bulan = 8;
        $tahun = 2025;

        $awalBulan = Carbon::create($tahun, $bulan, 1)->startOfDay();
        $akhirBulan = $awalBulan->copy()->endOfMonth();

        // Ambil peserta aktif
        $totalPeserta = User::where('role', 'peserta')->count();

        // Cek apakah hari kerja
        $isWeekday = $today->isWeekday();

        if ($isWeekday) {
            $hadir = Absensi::whereDate('tanggal', $today)
                ->whereHas('user', fn($q) => $q->where('role', 'peserta'))
                ->whereNotNull('jam_masuk')
                ->count();

            // 🔁 Query dasar untuk hitung terlambat
            $queryTerlambat = Absensi::whereDate('tanggal', $today)
                ->whereHas('user', fn($q) => $q->where('role', 'peserta'))
                ->whereNotNull('jam_masuk');

            if ($today->isFriday()) {
                // 🟡 Jumat: wajib masuk pukul 07.30, toleransi 15 menit → batas akhir 07.45
                $terlambat = $queryTerlambat->whereTime('jam_masuk', '>', '07:45:00')->count();
            } else {
                // 🟢 Senin–Kamis & Sabtu: wajib masuk pukul 08.00, toleransi 15 menit → batas akhir 08.15
                $terlambat = $queryTerlambat->whereTime('jam_masuk', '>', '08:15:00')->count();
            }

            $tidakHadir = max(0, $totalPeserta - $hadir);
        } else {
            $hadir = 0;
            $terlambat = 0;
            $tidakHadir = 0;
        }

        // ✅ Izin yang disetujui di bulan ini
        $izin = Izin::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->whereHas('user', fn($q) => $q->where('role', 'peserta'))
            ->whereRaw('LOWER(status) LIKE ?', ['%setuj%'])
            ->count();

        // ✅ Pengajuan pending di bulan ini
        $pending = Izin::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->whereHas('user', fn($q) => $q->where('role', 'peserta'))
            ->whereRaw('LOWER(status) IN (?, ?)', ['pending', 'menunggu'])
            ->count();

        // Data absensi hari ini
        $absensiHariIni = Absensi::with('user')
            ->whereDate('tanggal', $today)
            ->whereHas('user', fn($q) => $q->where('role', 'peserta'))
            ->get();

        // Tambah flag lembur
        $absensiHariIni->transform(function ($absen) use ($today) {
            $absen->is_weekend = !$today->isWeekday();
            $absen->is_lembur = $absen->is_weekend && ($absen->jam_masuk || $absen->jam_keluar);
            return $absen;
        });

        return view('dashboard-sdm', compact(
            'totalPeserta',
            'hadir',
            'terlambat',
            'tidakHadir',
            'izin',
            'pending',
            'absensiHariIni',
            'isWeekday'
        ));
    }
}