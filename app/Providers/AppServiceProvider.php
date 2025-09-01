<?php

namespace App\Providers;

use Illuminate\Support\Facades\View; // ✅ Ini yang benar
use Illuminate\Support\ServiceProvider;
use App\Models\Izin;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share data ke sidebar
        View::composer('sidebar.magang', function ($view) {
            $jumlah = 0;

            if (Auth::check()) {
                $userId = Auth::id();

                // Hitung izin yang disetujui dalam 24 jam terakhir
                $jumlah = Izin::where('user_id', $userId)
                    ->where('status', 'Disetujui')
                    ->where('created_at', '>=', now()->subHours(24))
                    ->count();
            }

            $view->with('jumlahNotifikasiIzin', $jumlah);
        });
    }
}