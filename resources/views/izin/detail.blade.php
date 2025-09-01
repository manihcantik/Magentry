<x-layouts.app title="Detail Permohonan Izin">
    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar SDM -->
    <x-sidebar.sdm />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">

            <!-- Judul dan Tombol Kembali Sejajar -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <h2 class="text-2xl font-semibold text-gray-800">Detail Permohonan Izin</h2>

                <a href="{{ url()->previous() }}"
                   class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>

            <!-- Card Utama -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden max-w-4xl mx-auto">
                <!-- Header Card (Berdasarkan Status) -->
                <div class="px-6 py-4 font-semibold text-white text-lg flex items-center space-x-2
                    @if($izin->status === 'Disetujui') bg-green-600
                    @elseif($izin->status === 'Ditolak') bg-red-600
                    @else bg-yellow-500 @endif">
                    @if($izin->status === 'Disetujui')
                        <i class="fas fa-check-circle"></i>
                        <span>Disetujui</span>
                    @elseif($izin->status === 'Ditolak')
                        <i class="fas fa-times-circle"></i>
                        <span>Ditolak</span>
                    @else
                        <i class="fas fa-clock"></i>
                        <span>Menunggu Persetujuan</span>
                    @endif
                </div>

                <!-- Body Card -->
                <div class="p-6 space-y-5">
                    <!-- Nama Pengaju -->
                    <div class="flex flex-col md:flex-row md:items-center gap-2">
                        <div class="font-medium text-gray-700 min-w-[140px]">Nama Pengaju</div>
                        <div class="text-gray-800">: {{ $izin->user->nama ?? 'Tidak diketahui' }}</div>
                    </div>

                    <!-- Jenis Izin -->
                    <div class="flex flex-col md:flex-row md:items-center gap-2">
                        <div class="font-medium text-gray-700 min-w-[140px]">Jenis Izin</div>
                        <div class="flex items-center text-gray-800">
                            : <i class="fas fa-calendar-alt text-blue-500 ml-2 mr-1.5"></i>
                            <span class="capitalize">{{ str_replace('_', ' ', $izin->jenis_izin) }}</span>
                        </div>
                    </div>

                    <!-- Tanggal Mulai -->
                    <div class="flex flex-col md:flex-row md:items-center gap-2">
                        <div class="font-medium text-gray-700 min-w-[140px]">Tanggal Mulai</div>
                        <div class="text-gray-800">: {{ \Carbon\Carbon::parse($izin->tanggal_mulai)->format('d F Y') }}</div>
                    </div>

                    <!-- Tanggal Selesai -->
                    <div class="flex flex-col md:flex-row md:items-center gap-2">
                        <div class="font-medium text-gray-700 min-w-[140px]">Tanggal Selesai</div>
                        <div class="text-gray-800">: {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->format('d F Y') }}</div>
                    </div>

                    <!-- Durasi -->
                    <div class="flex flex-col md:flex-row md:items-center gap-2">
                        <div class="font-medium text-gray-700 min-w-[140px]">Durasi</div>
                        <div class="text-gray-800">:
                            <span class="font-bold text-blue-600">
                                {{ \Carbon\Carbon::parse($izin->tanggal_mulai)->diffInDays($izin->tanggal_selesai) + 1 }} hari
                            </span>
                        </div>
                    </div>

                    <!-- Alasan -->
                    <div class="flex flex-col md:flex-row gap-2">
                        <div class="font-medium text-gray-700 min-w-[140px]">Alasan</div>
                        <div class="text-gray-800">: {{ $izin->alasan }}</div>
                    </div>
                </div>

                <!-- Footer: Tombol Aksi (jika status Menunggu) -->
                @if($izin->status === 'menunggu')
                    <div class="px-6 py-4 bg-gray-50 border-t flex flex-wrap gap-3">
                        <a href="{{ route('izin.edit', $izin->id) }}"
                           class="flex items-center bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium px-4 py-2 rounded transition">
                            <i class="fas fa-edit mr-2"></i> Edit Pengajuan
                        </a>
                        <form action="{{ route('izin.destroy', $izin->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="flex items-center bg-red-500 hover:bg-red-600 text-white text-sm font-medium px-4 py-2 rounded transition"
                                    onclick="return confirm('Yakin ingin membatalkan pengajuan ini?')">
                                <i class="fas fa-trash-alt mr-2"></i> Batalkan
                            </button>
                        </form>
                    </div>
                @endif
            </div>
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