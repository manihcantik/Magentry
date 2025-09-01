<aside id="sidebar"
       class="w-64 bg-white min-h-screen shadow-lg fixed inset-y-0 left-0 z-50 transform -translate-x-full transition-transform duration-300 ease-in-out">
    <div class="p-4 border-b border-gray-200">
        <h2 class="text-lg font-bold text-gray-800">Magentry</h2>
        <p class="text-sm text-gray-600">Sistem Absensi Magang</p>
    </div>
    <nav class="p-4">
        <ul class="space-y-2">
            <!-- Dashboard -->
            <li>
                <a href="/dashboard-sdm"
                   class="flex items-center space-x-3 p-3 rounded-lg font-medium
                        {{ request()->is('dashboard-sdm') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard SDM</span>
                </a>
            </li>

            <!-- Kelola Akun Pengguna -->
            <li>
                <a href="/user"
                   class="flex items-center space-x-3 p-3 rounded-lg font-medium
                        {{ request()->is('user') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-users-cog"></i>
                    <span>Kelola Akun Pengguna</span>
                </a>
            </li>

            <!-- Monitoring Absensi -->
            <li>
                <a href="/monitoring_absensi"
                   class="flex items-center space-x-3 p-3 rounded-lg font-medium
                        {{ request()->is('monitoring_absensi') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-user-check"></i>
                    <span>Monitoring Absensi</span>
                </a>
            </li>

            <!-- Daftar Permohonan Izin -->
            <li>
                <a href="{{ route('izin.persetujuan') }}"
                   class="flex items-center space-x-3 p-3 rounded-lg font-medium
                        {{ request()->is('izin/persetujuan') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-check-circle"></i>
                    <span>Daftar Permohonan Izin</span>
                    @php
                        $jumlahMenunggu = \App\Models\Izin::whereRaw('LOWER(status) = ?', ['menunggu'])->count();
                    @endphp
                    @if ($jumlahMenunggu > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded-full">
                            {{ $jumlahMenunggu }}
                        </span>
                    @endif
                </a>
            </li>
            <li>
            <a href="{{ route('izin.daftar') }}"
            class="flex items-center space-x-3 p-3 rounded-lg font-medium text-gray-700 hover:bg-gray-100">
                <i class="fas fa-calendar-alt"></i>
                <span>History Izin Peserta Magang</span>
                @php
                    // Tentukan bulan dan tahun (gunakan sekarang)
                    $bulan = now()->month;
                    $tahun = now()->year;

                    // Hitung jumlah izin yang disetujui di bulan ini
                    $izinBulanIni = \App\Models\Izin::whereHas('user', fn($q) => $q->where('role', 'peserta'))
                        ->whereRaw('LOWER(status) LIKE ?', ['%setuj%']) // 'Disetujui', 'disetujui'
                        ->where(function ($query) use ($bulan, $tahun) {
                            // Cari izin yang aktif di bulan ini
                            $query->where(function ($q) use ($bulan, $tahun) {
                                    $q->whereMonth('tanggal_mulai', $bulan)
                                    ->whereYear('tanggal_mulai', $tahun);
                                })
                                ->orWhere(function ($q) use ($bulan, $tahun) {
                                    $q->whereMonth('tanggal_selesai', $bulan)
                                    ->whereYear('tanggal_selesai', $tahun);
                                })
                                ->orWhere(function ($q) use ($bulan, $tahun) {
                                    $awalBulan = \Carbon\Carbon::create($tahun, $bulan, 1)->startOfMonth();
                                    $akhirBulan = $awalBulan->copy()->endOfMonth();
                                    $q->where('tanggal_mulai', '<', $awalBulan)
                                    ->where('tanggal_selesai', '>', $akhirBulan);
                                });
                        })
                        ->count();
                @endphp
                @if ($izinBulanIni > 0)
                    <span class="ml-auto bg-green-500 text-white text-xs font-semibold px-2 py-1 rounded-full">
                        {{ $izinBulanIni }}
                    </span>
                @endif
            </a>
        </li>

            <!-- Kelola Hubungi Kami -->
            <li>
                <a href="{{ route('kontak.index') }}"
                   class="flex items-center space-x-3 p-3 rounded-lg font-medium
                        {{ request()->is('kontak') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-envelope"></i>
                    <span>Kelola Hubungi Kami</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>