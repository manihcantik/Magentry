<aside id="sidebar"
       class="w-64 bg-white min-h-screen shadow-lg fixed inset-y-0 left-0 z-50 transform -translate-x-full transition-transform duration-300 ease-in-out">
    <div class="p-4 border-b border-gray-200">
        <h2 class="text-lg font-bold text-gray-800">Magentry</h2>
        <p class="text-sm text-gray-600">Sistem Absensi Magang</p>
    </div>
    <nav class="p-4">
        <ul class="space-y-2">
            <li>
                <a href="{{ route('dashboard') }}"
                   class="flex items-center space-x-3 p-3 rounded-lg font-medium
                        {{ request()->is('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('history') }}"
                   class="flex items-center space-x-3 p-3 rounded-lg font-medium
                        {{ request()->is('histori') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-clock"></i>
                    <span>Histori</span>
                </a>
            </li>
            <li>
                <!-- Menu Izin & Cuti dengan Badge Notifikasi -->
                @php
                    $jumlahNotifikasiIzin = $jumlahNotifikasiIzin ?? 0;
                @endphp

                <a href="{{ route('izin.index') }}"
                   class="flex items-center space-x-3 p-3 rounded-lg font-medium
                        {{ request()->is('izin-cuti*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Izin/Cuti</span>
                    @if($jumlahNotifikasiIzin > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full animate-pulse">
                            {{ $jumlahNotifikasiIzin }}
                        </span>
                    @endif
                </a>
            </li>
        </ul>
    </nav>
</aside>