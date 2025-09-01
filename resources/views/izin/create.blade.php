<x-layouts.app title="Ajukan Izin">
    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header (tempat tombol hamburger) -->
    <x-header />

    <!-- Sidebar (dibuat tersembunyi default) -->
    <x-sidebar.magang />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">
            <!-- Form Izin -->
            <div class="max-w-xl mx-auto bg-white rounded-xl shadow-lg p-8">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Ajukan Izin/Cuti</h1>
                    <p class="text-gray-500 mt-1">Isi formulir di bawah ini untuk mengajukan izin atau cuti.</p>
                </div>

                <form action="{{ route('izin.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Jenis Izin -->
                    <div>
                        <label for="jenis_izin" class="block font-medium text-gray-700 mb-2">Jenis Izin</label>
                        <select name="jenis_izin" id="jenis_izin"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">Pilih Jenis</option>
                            <option value="sakit">Sakit</option>
                            <option value="izin_pribadi">Izin Pribadi</option>
                            <option value="cuti_tahunan">Cuti Tahunan</option>
                        </select>
                    </div>

                    <!-- Tanggal Mulai & Selesai -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                   required>
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                   required>
                        </div>
                    </div>

                    <!-- Alasan -->
                    <div>
                        <label class="block font-medium text-gray-700 mb-2">Alasan</label>
                        <textarea name="alasan" rows="4"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                  placeholder="Jelaskan alasan pengajuan izin/cuti..." required></textarea>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-between pt-6">
                        <a href="{{ route('izin.index') }}"
                           class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-medium">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                            <span>Kirim Pengajuan</span>
                        </button>
                    </div>
                </form>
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