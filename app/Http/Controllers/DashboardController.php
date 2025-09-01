<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Izin;
use Illuminate\View\View;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Ambil awal & akhir bulan ini
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        $jumlahHariBulanIni = $endOfMonth->day;

        // Ambil absensi bulan ini
        $absensiBulanIni = Absensi::where('user_id', $user->id)
            ->whereMonth('checkin_at', now()->month)
            ->whereYear('checkin_at', now()->year)
            ->get();

        // Ambil izin bulan ini
        $izinBulanIni = Izin::where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->whereMonth('tanggal_mulai', now()->month)
            ->whereYear('tanggal_mulai', now()->year)
            ->get();

        // Hitung total hadir
        $totalHadir = $absensiBulanIni->count();

        // Hitung terlambat & tepat waktu
        $terlambat = 0;
        $tepatWaktu = 0;

        foreach ($absensiBulanIni as $absen) {
            $jamMasuk = Carbon::parse($absen->checkin_at);
            $hari = $jamMasuk->dayOfWeek; // 0=Sun, 1=Mon, ..., 5=Fri, 6=Sat
            $jamMasukTime = $jamMasuk->format('H:i:s');

            // Tentukan batas toleransi berdasarkan hari
            if ($hari === 5) {
                // Jumat: wajib 07.30, toleransi sampai 07.45
                $batasToleransi = '07:45:00';
            } else {
                // Senin–Kamis & Sabtu: wajib 08.00, toleransi sampai 08.15
                $batasToleransi = '08:15:00';
            }

            if ($jamMasukTime > $batasToleransi) {
                $terlambat++;
            } else {
                $tepatWaktu++;
            }
        }
        // Hitung total izin
        $totalIzin = $izinBulanIni->count();

        // Hitung total jam kerja
        $totalJamKerja = $absensiBulanIni->sum(function ($absen) {
            if ($absen->checkout_at) {
                return Carbon::parse($absen->checkin_at)->diffInHours(Carbon::parse($absen->checkout_at));
            }
            return 0;
        });

        // Performa persentase
        $performa = $jumlahHariBulanIni > 0 ? round(($totalHadir / $jumlahHariBulanIni) * 100) . '%' : '0%';

        // Trend performa (dibandingkan target minimal 16 kehadiran)
        $trendPerforma = $totalHadir;

        // Aktivitas terbaru
        $aktivitasTerbaru = Absensi::where('user_id', $user->id)
            ->whereNotNull('checkin_at')
            ->orderBy('checkin_at', 'desc')
            ->limit(5)
            ->get();

        // Status harian (Lembur, Bolos, Tepat Waktu)
        $statusHarian = [];
        foreach ($absensiBulanIni as $absen) {
            if ($absen->checkout_at) {
                $jamKerja = Carbon::parse($absen->checkin_at)->diffInHours(Carbon::parse($absen->checkout_at));
                $status = 'Tepat Waktu';

                if ($jamKerja > 8) {
                    $status = 'Lembur';
                } elseif ($jamKerja < 8) {
                    $status = 'Bolos';
                }

                $statusHarian[] = [
                    'tanggal' => Carbon::parse($absen->checkin_at)->toDateString(),
                    'jam_kerja' => $jamKerja,
                    'status' => $status,
                ];
            }
        }

        return view('dashboard', compact(
            'totalHadir',
            'jumlahHariBulanIni',
            'totalIzin',
            'totalJamKerja',
            'performa',
            'trendPerforma',
            'aktivitasTerbaru',
            'statusHarian'
        ));
    }
}
