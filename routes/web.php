<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AbsensiController;

// Login & Auth
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/', [LoginController::class, 'login'])->name('login.process');

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Lengkapi profil
Route::get('/lengkapi-profil', [ProfileController::class, 'formLengkapiProfil'])->name('profil.lengkapi');
Route::post('/lengkapi-profil', [ProfileController::class, 'simpanProfil'])->name('profil.simpan');

// Hubungi Kami
Route::get('/hubungi_kami', function () {
    return view('hubungi_kami', ['title' => 'Daftar Sekarang']);
});

// Dashboard (wajib login)
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Check In
    Route::get('/checkin', [AbsensiController::class, 'checkin'])->name('checkin');
    Route::post('/checkin', [AbsensiController::class, 'store'])->name('checkin.store');

    // Check Out
    Route::get('/checkout', [AbsensiController::class, 'showCheckoutForm'])->name('checkout');
    Route::post('/checkout', [AbsensiController::class, 'checkout'])->name('checkout.store');

    // Hapus Foto (opsional)
    Route::post('/hapus-foto', [AbsensiController::class, 'hapusFoto'])->name('hapusFoto');
});

Route::get('/izin-cuti', [App\Http\Controllers\IzinController::class, 'index'])->name('izin.index');

// Tampilkan form
Route::get('/izin-cuti/ajukan', [App\Http\Controllers\IzinController::class, 'create'])->name('izin.create');

// Simpan pengajuan
Route::post('/izin-cuti/ajukan', [App\Http\Controllers\IzinController::class, 'store'])->name('izin.store');

Route::middleware(['auth'])->group(function () {
    // Daftar Izin
    Route::get('/izin', function () {
        return view('izin.index');
    })->name('izin.index');

    // Form Ajukan Izin
    Route::get('/izin/create', function () {
        return view('izin.create');
    })->name('izin.create');

    // Simpan Izin
    Route::post('/izin', function () {
        // Di sini nanti logika simpan ke database
        return redirect()->route('izin.index')->with('success', 'Pengajuan izin berhasil dikirim!');
    })->name('izin.store');
});

use App\Http\Controllers\IzinController;

Route::middleware(['auth'])->group(function () {
    // Daftar izin
    Route::get('/izin', [IzinController::class, 'index'])->name('izin.index');
    Route::get('/izin/daftar', [IzinController::class, 'daftar'])->name('izin.daftar');

    // Form pengajuan izin
    Route::get('/izin/create', [IzinController::class, 'create'])->name('izin.create');
    Route::post('/izin', [IzinController::class, 'store'])->name('izin.store');

    // Persetujuan
    Route::get('/izin/persetujuan', [IzinController::class, 'persetujuan'])->name('izin.persetujuan');
    Route::post('/izin/{izin}/approve', [IzinController::class, 'approve'])->name('izin.approve');
    Route::post('/izin/{izin}/reject', [IzinController::class, 'reject'])->name('izin.reject');

    // Detail izin
    Route::get('/izin/{izin}', [IzinController::class, 'show'])->name('izin.show');
});

use App\Http\Controllers\DashboardController;

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

use App\Http\Controllers\HistoryController;

Route::get('/history', [HistoryController::class, 'history'])->name('history')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

use App\Http\Controllers\SettingProfileController;

Route::middleware('auth')->group(function () {
    Route::get('/profil', [SettingProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [SettingProfileController::class, 'update'])->name('profile.update');

});


use App\Models\Absensi; 
use Carbon\Carbon;

Route::get('/waktu-absen', function () {
    $data = Absen::first();
    $waktuAsli = $data->waktu;
    $waktuWIB = Carbon::parse($waktuAsli)->setTimezone('Asia/Jakarta');

    return $waktuWIB->toDateTimeString();
});

use App\Http\Controllers\KontakController;

Route::get('/hubungi_kami', [KontakController::class, 'form'])->name('hubungi.form');
Route::post('/hubungi_kami', [KontakController::class, 'kirim'])->name('hubungi.kirim');


Route::middleware(['auth'])->group(function () {
    Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
    Route::delete('/kontak/{id}', [KontakController::class, 'destroy'])->name('kontak.destroy');

    // Untuk pengguna
Route::get('/hubungi-kami', [KontakController::class, 'form'])->name('hubungi.kami');
Route::post('/kontak/kirim', [KontakController::class, 'kirim'])->name('kontak.kirim');

// Untuk admin/SDM
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::delete('/kontak/{id}', [KontakController::class, 'destroy'])->name('kontak.destroy');

// Custom actions
Route::post('/kontak/{kontak}/tandai', [KontakController::class, 'tandai'])->name('kontak.tandai');
Route::post('/kontak/{kontak}/batal_tandai', [KontakController::class, 'batalTandai'])->name('kontak.batal_tandai');

});

use App\Http\Controllers\DashboardSdmController;

Route::get('/dashboard-sdm', [DashboardSdmController::class, 'index'])->name('dashboard.sdm');


use App\Http\Controllers\UserManagementController;

Route::middleware(['auth'])->group(function () {
    Route::get('/user', [UserManagementController::class, 'index'])->name('user.index');
    Route::get('/user/{id}/edit', [UserManagementController::class, 'edit'])->name('user.edit');
    Route::put('/user/{id}', [UserManagementController::class, 'update'])->name('user.update');
    Route::delete('/user/{id}', [UserManagementController::class, 'destroy'])->name('user.destroy');
    Route::post('/user/{id}/reset-password', [UserManagementController::class, 'resetPassword'])->name('user.reset-password');
    Route::post('/user', [UserManagementController::class, 'store'])->name('user.store');
    Route::get('/user/create', [UserManagementController::class, 'create'])->name('user.create');
    Route::resource('user', UserManagementController::class);
    Route::post('/user/{id}/reset-password', [UserManagementController::class, 'resetPassword'])->name('user.reset-password');
});

use App\Http\Controllers\AbsensiMonitoringController;
Route::get('/monitoring_absensi', [AbsensiMonitoringController::class, 'index'])
    ->name('monitoring_absensi')
    ->middleware('auth');

Route::get('/monitoring_absensi/{id}', [AbsensiMonitoringController::class, 'show'])
    ->name('monitoring_absensi.detail')
    ->middleware('auth');

Route::get('/monitoring_absensi/download', [AbsensiMonitoringController::class, 'download'])->name('monitoring_absensi.download');



Route::middleware(['auth'])->group(function () {
    // Tampilkan daftar pesan kontak
    Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');

    // Hapus pesan kontak
    Route::delete('/kontak/{id}', [KontakController::class, 'destroy'])->name('kontak.destroy');
});

Route::get('/face', function () {
    return view('face');
});


Route::post('/user/{id}/reset-password', [UserManagementController::class, 'resetPassword'])
    ->name('user.reset-password');

    // Reverse Geocoding Proxy (hindari CORS)
Route::get('/api/reverse-geocode', function (Request $request) {
    $lat = $request->lat;
    $lon = $request->lon;

    if (!$lat || !$lon) {
        return response()->json(['display_name' => 'Koordinat tidak valid']);
    }

    $url = "https://nominatim.openstreetmap.org/reverse?format=json&lat={$lat}&lon={$lon}&email=your-email@example.com";
    $context = stream_context_create([
        'http' => [
            'header' => "User-Agent: LaravelApp (your-email@example.com)\r\n"
        ]
    ]);

    $response = file_get_contents($url, false, $context);
    $data = $response ? json_decode($response, true) : null;

    return $data ? $data : ['display_name' => 'Alamat tidak ditemukan'];
});



Route::middleware(['auth'])->group(function () {
    Route::get('/izin', [IzinController::class, 'index'])->name('izin.index');
    Route::get('/izin/create', [IzinController::class, 'create'])->name('izin.create');
    Route::post('/izin', [IzinController::class, 'store'])->name('izin.store');
    
    // 🔧 Tambahkan ini:
    Route::get('/izin/{izin}/edit', [IzinController::class, 'edit'])->name('izin.edit');
    Route::put('/izin/{izin}', [IzinController::class, 'update'])->name('izin.update');
    
    Route::delete('/izin/{izin}', [IzinController::class, 'destroy'])->name('izin.destroy');
});


// routes/web.php



// Untuk pengguna
Route::get('/hubungi_kami', [KontakController::class, 'form'])->name('kontak.form');
Route::post('/hubungi_kami', [KontakController::class, 'kirim'])->name('kontak.kirim');

// Untuk admin/SDM
Route::middleware(['auth'])->group(function () {
    Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
    Route::post('/kontak/{kontak}/tandai', [KontakController::class, 'tandai'])->name('kontak.tandai');
    Route::post('/kontak/{kontak}/batal-tandai', [KontakController::class, 'batalTandai'])->name('kontak.batal_tandai');
    Route::delete('/kontak/{kontak}', [KontakController::class, 'destroy'])->name('kontak.destroy');
});

