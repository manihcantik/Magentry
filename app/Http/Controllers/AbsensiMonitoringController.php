<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Response;

class AbsensiMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $now = now();

        // ✅ Hanya with('user'), tanpa divisi
        $query = Absensi::with('user')->orderBy('tanggal', 'desc');

        if ($request->filled('nama')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->nama . '%');
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('bulan')) {
            $bulan = Carbon::parse($request->bulan);
            $query->whereYear('tanggal', $bulan->year)
                  ->whereMonth('tanggal', $bulan->month);
        }

        if ($request->filled('filter_waktu')) {
            switch ($request->filter_waktu) {
                case 'today':
                    $query->whereDate('tanggal', $now->toDateString());
                    break;
                case 'this_week':
                    $query->whereBetween('tanggal', [
                        $now->startOfWeek()->toDateString(),
                        $now->endOfWeek()->toDateString(),
                    ]);
                    break;
                case 'this_month':
                    $query->whereMonth('tanggal', $now->month)
                          ->whereYear('tanggal', $now->year);
                    break;
                case 'last_month':
                    $lastMonth = $now->copy()->subMonth();
                    $query->whereMonth('tanggal', $lastMonth->month)
                          ->whereYear('tanggal', $lastMonth->year);
                    break;
            }
        }

        $absensiList = $query->paginate(10)->appends($request->query());

        $availableMonths = Absensi::selectRaw('DATE_FORMAT(tanggal, "%Y-%m") as bulan')
            ->distinct()
            ->orderByRaw('bulan DESC')
            ->get()
            ->pluck('bulan')
            ->map(function ($bulan) {
                return [
                    'value' => $bulan,
                    'label' => Carbon::parse($bulan . '-01')->translatedFormat('F Y'),
                ];
            });

        return view('monitoring_absensi', [
            'absensiList' => $absensiList,
            'availableMonths' => $availableMonths,
        ]);
    }

    public function show($id)
    {
        // ✅ Hanya with('user')
        $absensi = Absensi::with('user')->findOrFail($id);
        return view('monitoring_absensi_detail', compact('absensi'));
    }

    public function download(Request $request)
    {
        if (!$request->filled('bulan')) {
            return back()->with('error', 'Pilih bulan terlebih dahulu untuk mengunduh data.');
        }

        $bulan = $request->bulan;
        $carbonBulan = Carbon::parse($bulan);

        // ✅ Hanya with('user')
        $data = Absensi::with('user')
            ->whereYear('tanggal', $carbonBulan->year)
            ->whereMonth('tanggal', $carbonBulan->month)
            ->get();

        $filename = 'absensi_' . $carbonBulan->format('Y_m') . '.csv';

        $csvContent = "Nama,Divisi,Tanggal,Jam Masuk,Jam Keluar,Lokasi Check-In,Lokasi Check-Out,Keterangan\n";

        foreach ($data as $absen) {
            $csvContent .= implode(",", [
                $absen->user->nama ?? '-',
                $absen->user->divisi ?? '-', // ✅ langsung ambil string
                $absen->tanggal,
                $absen->jam_masuk ?? '-',
                $absen->jam_keluar ?? '-',
                $absen->lokasi_checkin ?? '-',
                $absen->lokasi_checkout ?? '-',
                $absen->keterangan ?? '-'
            ]) . "\n";
        }

        return Response::make($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }
}