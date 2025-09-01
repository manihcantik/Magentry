<x-layouts.app>
    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar SDM -->
    <x-sidebar.sdm />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">
            <x-layouts.welcome-banner />

            {{-- Kartu Statistik --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-4">
                <x-card.stats-card 
                    label="Total"
                    icon="fas fa-users"
                    icon-bg="bg-purple-100 text-purple-600"
                    :value="$totalPeserta"
                    :trend="'+' . $totalPeserta . ' peserta'"
                    trend-class="text-purple-600"
                />

                <x-card.stats-card 
                    label="Hadir"
                    icon="fas fa-check-circle"
                    icon-bg="bg-green-100 text-green-600"
                    :value="$hadir"
                    :trend="'+' . $hadir . ' hari ini'"
                    trend-class="text-green-600"
                />

                <x-card.stats-card 
                    label="Terlambat"
                    icon="fas fa-clock"
                    icon-bg="bg-yellow-100 text-yellow-600"
                    :value="$terlambat"
                    :trend="'+' . $terlambat . ' hari ini'"
                    trend-class="text-yellow-600"
                />

                <x-card.stats-card 
                    label="Tidak Hadir"
                    icon="fas fa-exclamation-triangle"
                    icon-bg="bg-red-100 text-red-600"
                    :value="$tidakHadir"
                    :trend="'+' . $tidakHadir . ' hari ini'"
                    trend-class="text-red-600"
                />

                <x-card.stats-card 
                    label="Izin"
                    icon="fas fa-calendar-alt"
                    icon-bg="bg-blue-100 text-blue-600"
                    :value="$izin"
                    :trend="'+' . $izin . ' izin bulan ini'"
                    trend-class="text-blue-600"
                />

                <x-card.stats-card 
                    label="Pending Izin"
                    icon="fas fa-hourglass-half"
                    icon-bg="bg-orange-100 text-orange-600"
                    :value="$pending"
                    :trend="'+' . $pending . ' menunggu'"
                    trend-class="text-orange-600"
                />
            </div>

              </div>
            </div>
        </div>
    </main>

    <!-- Script Toggle Sidebar (SAMA PERSIS SEPERTI DASHBOARD) -->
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