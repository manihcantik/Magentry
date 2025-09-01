<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Illuminate\Support\Carbon;

class HistoryController extends Controller
{
    public function history()
    {
        $user = auth()->user();

        $absensi = Absensi::where('user_id', $user->id)
            ->orderByDesc('tanggal')
            ->get();

        $histories = $absensi->map(function ($absen) {
            $jamKerja = null;
            $status = 'Belum Checkout';

            if ($absen->checkin_at && $absen->checkout_at) {
                $menitKerja = Carbon::parse($absen->checkin_at)
                    ->diffInMinutes(Carbon::parse($absen->checkout_at));

                $jamKerja = round($menitKerja / 60, 2);

                if ($jamKerja > 8) {
                    $status = 'Lembur';
                } elseif ($jamKerja < 8) {
                    $status = 'Bolos';
                } else {
                    $status = 'Tepat Waktu';
                }
            }

            return [
                'tanggal'      => $absen->tanggal,
                'jam_masuk'    => $absen->jam_masuk ?? '-',
                'jam_keluar'   => $absen->jam_keluar ?? '-',
                'foto_masuk'   => $absen->foto_masuk ?? null,
                'foto_keluar'  => $absen->foto_keluar ?? null,
                'jam_kerja'    => $jamKerja ?? '-',
                'status'       => $status,
            ];
        });

        return view('history', compact('histories'));
    }
}
