<x-layouts.app title="Detail Absensi">
    <div class="max-w-4xl mx-auto p-5 sm:p-6 lg:p-8">
        <!-- Kartu Utama -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5 text-white">
                <h1 class="text-2xl font-bold flex items-center gap-2">
                    📄 Detail Presensi
                </h1>
                <p class="text-blue-100 text-sm mt-1">Informasi lengkap kehadiran peserta</p>
            </div>

            <!-- Konten Utama -->
            <div class="p-6 space-y-6">
                <!-- Informasi Utama -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Informasi Peserta Magang</h2>
                        <div class="space-y-3 text-sm">
                            <p><span class="font-medium text-gray-700">Nama:</span> <span class="text-gray-900">{{ $absensi->user->nama }}</span></p>
                            <p><span class="font-medium text-gray-700">Divisi:</span> <span class="text-gray-900">{{ $absensi->user->divisi ?? '-' }}</span></p>
                            <p><span class="font-medium text-gray-700">Tanggal:</span> <span class="text-gray-900">{{ \Carbon\Carbon::parse($absensi->tanggal)->translatedFormat('d F Y') }}</span></p>
                            <p><span class="font-medium text-gray-700">Keterangan:</span> <span class="text-gray-900">{{ $absensi->keterangan ?? '-' }}</span></p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Waktu & Lokasi</h2>
                        <div class="space-y-3 text-sm">
                            <p><span class="font-medium text-gray-700">Jam Masuk:</span>
                                <span class="text-green-700 font-semibold">{{ $absensi->jam_masuk ?? '-' }}</span>
                            </p>
                            <p><span class="font-medium text-gray-700">Jam Keluar:</span>
                                <span class="text-red-700 font-semibold">{{ $absensi->jam_keluar ?? '-' }}</span>
                            </p>
                            <p><span class="font-medium text-gray-700">Lokasi Masuk:</span> <span class="text-gray-900">{{ $absensi->lokasi_checkin ?? '-' }}</span></p>
                            <p><span class="font-medium text-gray-700">Lokasi Keluar:</span> <span class="text-gray-900">{{ $absensi->lokasi_checkout ?? '-' }}</span></p>
                        </div>
                    </div>
                </div>

                <!-- Foto Masuk & Keluar -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                    <!-- Foto Masuk -->
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <span>📸</span> Foto Saat Check-In
                        </h3>
                        @if ($absensi->foto_masuk)
                            <div class="group block cursor-pointer" onclick="showImage('{{ asset($absensi->foto_masuk) }}')">
                                <img src="{{ asset($absensi->foto_masuk) }}"
                                     alt="Foto Masuk"
                                     class="w-full max-w-xs rounded-lg shadow-md border transition-transform duration-300 group-hover:scale-105">
                            </div>
                        @else
                            <div class="w-full max-w-xs bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center py-8 text-gray-500 text-sm">
                                <span class="text-xl mb-2">📷</span>
                                Tidak ada foto masuk
                            </div>
                        @endif
                    </div>

                    <!-- Foto Keluar -->
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <span>📸</span> Foto Saat Check-Out
                        </h3>
                        @if ($absensi->foto_keluar)
                            <div class="group block cursor-pointer" onclick="showImage('{{ asset($absensi->foto_keluar) }}')">
                                <img src="{{ asset($absensi->foto_keluar) }}"
                                     alt="Foto Keluar"
                                     class="w-full max-w-xs rounded-lg shadow-md border transition-transform duration-300 group-hover:scale-105">
                            </div>
                        @else
                            <div class="w-full max-w-xs bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center py-8 text-gray-500 text-sm">
                                <span class="text-xl mb-2">📷</span>
                                Tidak ada foto keluar
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Status Absensi -->
                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <h3 class="font-semibold text-blue-800 mb-2">Status Kehadiran</h3>
                    <div class="flex flex-wrap gap-3">
                        @if ($absensi->jam_masuk && $absensi->jam_keluar)
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">✅ Lengkap</span>
                        @elseif ($absensi->jam_masuk)
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">🟡 Belum Check-Out</span>
                        @else
                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">🔴 Belum Absen</span>
                        @endif

                        @if ($absensi->jam_masuk)
                            @php
                                $waktuMasuk = \Carbon\Carbon::createFromFormat('H:i:s', $absensi->jam_masuk);
                                $batas = \Carbon\Carbon::createFromTime(8, 15, 0);
                                $statusKedatangan = $waktuMasuk <= $batas ? 'Tepat Waktu' : 'Terlambat';
                                $warna = $waktuMasuk <= $batas ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                            @endphp
                            <span class="px-3 py-1 {{ $warna }} rounded-full text-sm font-medium">
                                {{ $statusKedatangan }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                <a href="{{ route('monitoring_absensi') }}"
                   class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium transition">
                    ← Kembali ke Monitoring Presensi
                </a>
            </div>
        </div>
    </div>

    <!-- ✅ MODAL PREVIEW GAMBAR -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="relative max-w-4xl max-h-full">
            <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-[90vh] rounded shadow-lg">
            <button onclick="closeImage()" class="absolute top-4 right-4 text-white text-3xl font-bold hover:text-gray-300 transition">&times;</button>
        </div>
    </div>

    <!-- ✅ SCRIPT MODAL -->
    <script>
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

        imageModal.addEventListener('click', (e) => {
            if (e.target === imageModal) closeImage();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeImage();
        });
    </script>
</x-layouts.app>