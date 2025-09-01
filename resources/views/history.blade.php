<x-layouts.app>
    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar -->
    <x-sidebar.magang />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">

            <!-- Bagian Judul dan Info User -->
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-2xl font-semibold text-center text-gray-800 mb-6">Riwayat Presensi</h2>

                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                    <!-- Informasi User -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-700">
                            <span class="font-semibold">Nama:</span> {{ auth()->user()->nama ?? auth()->user()->name }}
                        </h3>
                        <h3 class="text-lg font-medium text-gray-700">
                            <span class="font-semibold">Divisi:</span> {{ auth()->user()->divisi ?? 'Belum diatur' }}
                        </h3>
                    </div>

                    <!-- Tombol Cetak -->
                    <div>
                        <button
                            onclick="printTable()"
                            class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded shadow text-sm transition"
                        >
                            Cetak Tabel
                        </button>
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Area yang Dicetak -->
            <div id="print-area">
                <div class="overflow-x-auto bg-white border rounded-lg shadow">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jam Masuk</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jam Keluar</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status Kedatangan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Foto Masuk</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Foto Keluar</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jam Kerja</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($histories as $history)
                                @php
                                    $jamMasuk = $history['jam_masuk'] ?? null;
                                    $statusKedatangan = '-';
                                    $warna = 'text-gray-500';

                                    if ($jamMasuk) {
                                        $waktuMasuk = \Carbon\Carbon::createFromFormat('H:i:s', $jamMasuk);
                                        $batasTepatWaktu = \Carbon\Carbon::createFromTime(8, 15, 0);

                                        if ($waktuMasuk <= $batasTepatWaktu) {
                                            $statusKedatangan = 'Tepat Waktu';
                                            $warna = 'bg-green-100 text-green-800';
                                        } else {
                                            $statusKedatangan = 'Terlambat';
                                            $warna = 'bg-red-100 text-red-800';
                                        }
                                    }
                                @endphp

                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 text-gray-700">{{ $history['tanggal'] ?? '-' }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $jamMasuk ?? '-' }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $history['jam_keluar'] ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        @if($jamMasuk)
                                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $warna }}">
                                                {{ $statusKedatangan }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if(!empty($history['foto_masuk']) && file_exists(public_path($history['foto_masuk'])))
                                            <img 
                                                src="{{ asset($history['foto_masuk']) }}" 
                                                alt="Foto Masuk" 
                                                class="w-16 h-20 object-cover rounded cursor-pointer hover:opacity-75"
                                                onclick="showImage('{{ asset($history['foto_masuk']) }}')"
                                            >
                                        @else
                                            <span class="text-gray-400 text-xs">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if(!empty($history['foto_keluar']) && file_exists(public_path($history['foto_keluar'])))
                                            <img 
                                                src="{{ asset($history['foto_keluar']) }}" 
                                                alt="Foto Keluar" 
                                                class="w-16 h-20 object-cover rounded cursor-pointer hover:opacity-75"
                                                onclick="showImage('{{ asset($history['foto_keluar']) }}')"
                                            >
                                        @else
                                            <span class="text-gray-400 text-xs">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-gray-700">{{ $history['jam_kerja'] ?? '-' }} jam</td>
                                    <td class="px-4 py-3">
                                        <span class="
                                            @if(($history['status'] ?? '') === 'Lembur') text-green-600 
                                            @elseif(($history['status'] ?? '') === 'Bolos') text-red-600 
                                            @else text-yellow-600 
                                            @endif
                                            font-medium
                                        ">
                                            {{ $history['status'] ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-gray-500 italic">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>Belum ada data presensi</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Preview Gambar -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="relative max-w-4xl max-h-full">
            <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-[90vh] rounded shadow-lg">
            <button onclick="closeImage()" class="absolute top-4 right-4 text-white text-3xl font-bold hover:text-gray-300 transition">&times;</button>
        </div>
    </div>

    <!-- Script -->
    <script>
        // === TOGGLE SIDEBAR ===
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

        // === CETAK TABEL ===
        function printTable() {
            const printContent = document.getElementById('print-area').innerHTML;
            const originalContent = document.body.innerHTML;

            document.body.innerHTML = `
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-center mb-4">Riwayat Absensi</h2>
                    <p><strong>Nama:</strong> {{ auth()->user()->nama ?? auth()->user()->name }}</p>
                    <p><strong>Divisi:</strong> {{ auth()->user()->divisi ?? 'Belum diatur' }}</p>
                    ${printContent}
                </div>
            `;
            window.print();
            document.body.innerHTML = originalContent;
            location.reload();
        }

        // === MODAL GAMBAR ===
        const imageModal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');

        function showImage(src) {
            modalImage.src = src;
            imageModal.classList.remove('hidden');
        }

        function closeImage() {
            modalImage.src = '';
            imageModal.classList.add('hidden');
        }

        imageModal.addEventListener('click', function (e) {
            if (e.target === imageModal) closeImage();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeImage();
        });
    </script>
</x-layouts.app>