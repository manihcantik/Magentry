<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Absensi;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    private $targetLatitude = -0.997793;
    private $targetLongitude = 100.369418;
    private $maxDistanceMeters = 200; // Radius 200 meter

    /**
     * Hitung jarak antara dua titik (Haversine Formula)
     */
    private function distanceInMeters($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meter
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $lat1 = deg2rad($lat1);
        $lat2 = deg2rad($lat2);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             sin($dLon / 2) * sin($dLon / 2) * cos($lat1) * cos($lat2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    public function checkin()
    {
        return view('checkin');
    }

    public function showCheckoutForm()
    {
        return view('checkout');
    }

    /**
     * Simpan Check In
     */
    public function store(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'selfieData' => 'required|string',
                'latitude'   => 'required|numeric',
                'longitude'  => 'required|numeric',
                'alamat'     => 'required|string',
            ]);

            $user = Auth::user();

            // Hitung jarak
            $distance = $this->distanceInMeters(
                $this->targetLatitude,
                $this->targetLongitude,
                $request->latitude,
                $request->longitude
            );

            if ($distance > $this->maxDistanceMeters) {
                return response()->json([
                    'success' => false,
                    'message' => 'Check In hanya dapat dilakukan dalam radius 200 meter dari lokasi kantor.',
                ], 403);
            }

            // Cek sudah check-in hari ini
            $sudahCheckin = Absensi::where('user_id', $user->id)
                ->whereDate('tanggal', Carbon::today())
                ->exists();

            if ($sudahCheckin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan Check In hari ini.',
                ], 400);
            }

            // Simpan foto masuk
            $imageName = 'masuk_' . $user->id . '_' . time() . '.jpg';
            $imagePath = 'foto_absensi/' . $imageName;

            $base64Str = preg_replace('/^data:image\/\w+;base64,/', '', $request->selfieData);
            $decodedImage = base64_decode($base64Str);

            if ($decodedImage === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mendekode gambar selfie.',
                ], 400);
            }

            file_put_contents(public_path($imagePath), $decodedImage);

            // Simpan data
            Absensi::create([
                'user_id'        => $user->id,
                'nama'           => $user->nama,
                'tanggal'        => Carbon::today(),
                'jam_masuk'      => Carbon::now()->format('H:i:s'),
                'foto_masuk'     => $imagePath,
                'lokasi_checkin' => $request->alamat,
                'checkin_at'     => Carbon::now(),
                'latitude'       => $request->latitude,
                'longitude'      => $request->longitude,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Check In berhasil disimpan!',
            ]);
        } catch (\Exception $e) {
            \Log::error('Check In Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan Check In.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Simpan Check Out
     */
    public function checkout(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'selfieData' => 'required|string',
                'latitude'   => 'required|numeric',
                'longitude'  => 'required|numeric',
                'alamat'     => 'required|string',
            ]);

            $user = Auth::user();

            // Hitung jarak
            $distance = $this->distanceInMeters(
                $this->targetLatitude,
                $this->targetLongitude,
                $request->latitude,
                $request->longitude
            );

            if ($distance > $this->maxDistanceMeters) {
                return response()->json([
                    'success' => false,
                    'message' => 'Check Out hanya dapat dilakukan dalam radius 200 meter dari lokasi kantor.',
                ], 403);
            }

            // Cek apakah sudah check-in
            $absensi = Absensi::where('user_id', $user->id)
                ->whereDate('tanggal', Carbon::today())
                ->first();

            if (!$absensi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum melakukan Check In hari ini.',
                ], 400);
            }

            // Cek apakah sudah check-out
            if ($absensi->jam_keluar) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan Check Out hari ini.',
                ], 400);
            }

            // Simpan foto keluar
            $imageName = 'keluar_' . $user->id . '_' . time() . '.jpg';
            $imagePath = 'foto_absensi/' . $imageName;

            $base64Str = preg_replace('/^data:image\/\w+;base64,/', '', $request->selfieData);
            $decodedImage = base64_decode($base64Str);

            if ($decodedImage === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mendekode gambar selfie.',
                ], 400);
            }

            file_put_contents(public_path($imagePath), $decodedImage);

            // Update data absensi
            $absensi->update([
                'foto_keluar'      => $imagePath,
                'lokasi_checkout'  => $request->alamat,
                'jam_keluar'       => Carbon::now()->format('H:i:s'),
                'checkout_at'      => Carbon::now(),
                'latitude_keluar'  => $request->latitude,
                'longitude_keluar' => $request->longitude,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Check Out berhasil disimpan!',
            ]);
        } catch (\Exception $e) {
            \Log::error('Check Out Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan Check Out.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}