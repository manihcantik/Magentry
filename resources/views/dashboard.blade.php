<x-layouts.app>
    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar -->
    <x-sidebar.magang />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 md:ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">
            <x-layouts.welcome-banner />

            <!-- Action Buttons -->
            <section class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 mt-6">
                <x-card.action-card
                    icon="fas fa-sign-in-alt"
                    icon-bg="bg-green-100"
                    title="Check In"
                    description="Mulai hari kerja Anda"
                    href="/checkin" />

                <x-card.action-card
                    icon="fas fa-sign-out-alt"
                    icon-bg="bg-pink-100"
                    title="Check Out"
                    description="Akhir hari kerja Anda"
                    href="/checkout" />
            </section>

            <!-- Stats Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mt-6">
                <x-card.stats-card
                    icon="fas fa-calendar-check"
                    icon-bg="bg-green-100"
                    label="Hadir Bulan Ini"
                    :value="$totalHadir . ' / ' . $jumlahHariBulanIni"
                    trend=""
                    trend-class="hidden" />

                <x-card.stats-card
                    icon="fas fa-user-clock"
                    icon-bg="bg-orange-100"
                    label="Total Izin"
                    :value="$totalIzin"
                    trend="0"
                    trend-class="text-gray-500" />

                <x-card.stats-card
                    icon="fas fa-clock"
                    icon-bg="bg-blue-100"
                    label="Jam Kerja"
                    value="{{ $totalJamKerja }}h"
                    :trend="($totalJamKerja - 120) > 0 ? '+' . ($totalJamKerja - 120) . 'h' : '0h'"
                    trend-class="{{ $totalJamKerja > 120 ? 'text-green-600' : 'text-gray-500' }}" />

                <x-card.stats-card
                    icon="fas fa-chart-line"
                    icon-bg="bg-purple-100"
                    label="Performa"
                    :value="$performa"
                    :trend="$trendPerforma"
                    trend-class="text-green-600" />
            </section>

            <!-- Status Harian -->
            <section class="bg-white p-4 sm:p-6 rounded-xl shadow mt-6">
                <h2 class="text-lg font-semibold mb-4 text-gray-800">Status Kehadiran Harian</h2>

                @forelse ($statusHarian as $status)
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between py-2 border-b border-gray-200 last:border-b-0">
                        <div class="text-gray-700 font-medium mb-1 sm:mb-0">
                            {{ \Carbon\Carbon::parse($status['tanggal'])->translatedFormat('l, d M Y') }}
                        </div>
                        <div class="text-sm flex items-center">
                            Jam Kerja: <strong class="ml-1">{{ $status['jam_kerja'] }} jam</strong>
                            @if ($status['status'] === 'Lembur')
                                <span class="ml-2 px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Lembur</span>
                            @elseif ($status['status'] === 'Bolos')
                                <span class="ml-2 px-2 py-1 text-xs bg-red-100 text-red-700 rounded">Bolos</span>
                            @else
                                <span class="ml-2 px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded">Tepat Waktu</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Belum ada data absensi bulan ini.</p>
                @endforelse
            </section>
        </div>
    </main>

    <!-- Script Toggle Sidebar -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebar-toggle');
            const overlay = document.getElementById('overlay');
            const mainContent = document.getElementById('main-content');

            if (!sidebar || !toggleBtn || !overlay) return;

            const openSidebar = () => {
                sidebar.classList.remove('-translate-x-full');
                overlay.style.display = 'block';
                // Optional: tambahkan efek blur atau shadow di main content
                mainContent.style.filter = 'blur(2px)';
            };

            const closeSidebar = () => {
                sidebar.classList.add('-translate-x-full');
                overlay.style.display = 'none';
                mainContent.style.filter = 'none';
            };

            toggleBtn.addEventListener('click', openSidebar);
            overlay.addEventListener('click', closeSidebar);
        });
    </script>
</x-layouts.app>