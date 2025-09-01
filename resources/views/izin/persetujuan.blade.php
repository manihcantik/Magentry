<x-layouts.app title="Daftar Permohonan Izin">
    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar SDM -->
    <x-sidebar.sdm />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-semibold mb-4 text-gray-800">Daftar Permohonan Izin</h2>

            <!-- Notifikasi -->
            @if (session('success'))
                <div class="bg-green-500 text-white p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Tabel Izin -->
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse border border-gray-300">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="border px-3 py-2 text-sm font-medium text-gray-700">No</th>
                            <th class="border px-3 py-2 text-sm font-medium text-gray-700">Nama Pengaju</th>
                            <th class="border px-3 py-2 text-sm font-medium text-gray-700">Jenis Izin</th>
                            <th class="border px-3 py-2 text-sm font-medium text-gray-700">Tanggal Mulai</th>
                            <th class="border px-3 py-2 text-sm font-medium text-gray-700">Tanggal Selesai</th>
                            <th class="border px-3 py-2 text-sm font-medium text-gray-700">Status</th>
                            <th class="border px-3 py-2 text-sm font-medium text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($izins as $izin)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="border px-3 py-2 text-sm">{{ $loop->iteration }}</td>
                                <td class="border px-3 py-2 text-sm">{{ $izin->user->nama ?? 'Tidak diketahui' }}</td>
                                <td class="border px-3 py-2 text-sm">{{ ucfirst(str_replace('_', ' ', $izin->jenis_izin)) }}</td>
                                <td class="border px-3 py-2 text-sm">{{ \Carbon\Carbon::parse($izin->tanggal_mulai)->format('d/m/Y') }}</td>
                                <td class="border px-3 py-2 text-sm">{{ \Carbon\Carbon::parse($izin->tanggal_selesai)->format('d/m/Y') }}</td>
                                <td class="border px-3 py-2 text-sm">
                                    @if ($izin->status === 'Disetujui')
                                        <span class="text-green-600 font-semibold">Disetujui</span>
                                    @elseif ($izin->status === 'Ditolak')
                                        <span class="text-red-600 font-semibold">Ditolak</span>
                                    @else
                                        <span class="text-yellow-600 font-semibold">Menunggu</span>
                                    @endif
                                </td>
                                <td class="border px-3 py-2 text-sm space-x-2">
                                    <!-- Setujui -->
                                    <form action="{{ route('izin.approve', $izin->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit"
                                                class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded text-sm">
                                            Setujui
                                        </button>
                                    </form>

                                    <!-- Tolak -->
                                    <form action="{{ route('izin.reject', $izin->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded text-sm">
                                            Tolak
                                        </button>
                                    </form>

                                    <!-- Detail (Modal) -->
                                    <a href="#"
                                       onclick="tampilkanDetail({{ json_encode([
                                           'nama' => $izin->user->nama ?? 'Tidak diketahui',
                                           'jenis_izin' => $izin->jenis_izin,
                                           'tanggal_mulai' => $izin->tanggal_mulai,
                                           'tanggal_selesai' => $izin->tanggal_selesai,
                                           'alasan' => $izin->alasan,
                                           'durasi' => \Carbon\Carbon::parse($izin->tanggal_mulai)->diffInDays($izin->tanggal_selesai) + 1,
                                           'status' => $izin->status,
                                           'bukti' => $izin->bukti ? asset('storage/' . $izin->bukti) : null
                                       ]) }})"
                                       class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded text-sm">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-sm text-gray-600">
                                    Tidak ada permohonan izin.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Detail -->
    <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-lg max-w-lg w-full mx-4 overflow-hidden">
            <!-- Header Modal -->
            <div id="modal-status-bg" class="px-6 py-4 text-white font-semibold text-lg flex items-center gap-2">
                <i id="modal-status-icon"></i>
                <span id="modal-status-text"></span>
            </div>

            <!-- Body Modal -->
            <div class="p-6 space-y-3 text-gray-800">
                <div class="flex gap-2">
                    <span class="font-medium text-gray-700 min-w-32">Nama Pengaju</span>
                    <span>: <span id="detail-nama"></span></span>
                </div>
                <div class="flex gap-2">
                    <span class="font-medium text-gray-700 min-w-32">Jenis Izin</span>
                    <span>: <span id="detail-jenis"></span></span>
                </div>
                <div class="flex gap-2">
                    <span class="font-medium text-gray-700 min-w-32">Tanggal Mulai</span>
                    <span>: <span id="detail-tanggal-mulai"></span></span>
                </div>
                <div class="flex gap-2">
                    <span class="font-medium text-gray-700 min-w-32">Tanggal Selesai</span>
                    <span>: <span id="detail-tanggal-selesai"></span></span>
                </div>
                <div class="flex gap-2">
                    <span class="font-medium text-gray-700 min-w-32">Durasi</span>
                    <span>: <span id="detail-durasi"></span> hari</span>
                </div>
                <div class="flex gap-2">
                    <span class="font-medium text-gray-700 min-w-32">Alasan</span>
                    <span>: <span id="detail-alasan"></span></span>
                </div>
                <!-- Bukti Dokumen -->
                <div id="bukti-container" class="hidden">
                    <span class="font-medium text-gray-700 min-w-32">Bukti</span>
                    <span>: 
                        <a id="bukti-link" href="#" target="_blank" class="text-blue-500 hover:underline">Lihat Dokumen</a>
                    </span>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="px-6 py-4 bg-gray-50 flex justify-end">
                <button onclick="tutupModal()"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm font-medium transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Script Toggle Sidebar & Modal -->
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

        // Fungsi Modal Detail
        function tampilkanDetail(data) {
            document.getElementById('detail-nama').textContent = data.nama;
            document.getElementById('detail-jenis').textContent = data.jenis_izin.split('_').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');
            document.getElementById('detail-tanggal-mulai').textContent = formatTanggal(data.tanggal_mulai);
            document.getElementById('detail-tanggal-selesai').textContent = formatTanggal(data.tanggal_selesai);
            document.getElementById('detail-durasi').textContent = data.durasi;
            document.getElementById('detail-alasan').textContent = data.alasan;

            const statusBg = document.getElementById('modal-status-bg');
            const statusIcon = document.getElementById('modal-status-icon');
            const statusText = document.getElementById('modal-status-text');

            if (data.status === 'Disetujui') {
                statusBg.className = 'px-6 py-4 bg-green-600 text-white font-semibold text-lg flex items-center gap-2';
                statusIcon.className = 'fas fa-check-circle';
            } else if (data.status === 'Ditolak') {
                statusBg.className = 'px-6 py-4 bg-red-600 text-white font-semibold text-lg flex items-center gap-2';
                statusIcon.className = 'fas fa-times-circle';
            } else {
                statusBg.className = 'px-6 py-4 bg-yellow-500 text-white font-semibold text-lg flex items-center gap-2';
                statusIcon.className = 'fas fa-clock';
            }
            statusText.textContent = data.status;

            // Tampilkan atau sembunyikan bukti
            const buktiContainer = document.getElementById('bukti-container');
            const buktiLink = document.getElementById('bukti-link');
            if (data.bukti) {
                buktiLink.href = data.bukti;
                buktiContainer.classList.remove('hidden');
            } else {
                buktiContainer.classList.add('hidden');
            }

            document.getElementById('detailModal').classList.remove('hidden');
        }

        function tutupModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Format tanggal
        function formatTanggal(tanggal) {
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            return new Date(tanggal).toLocaleDateString('id-ID', options);
        }
    </script>
</x-layouts.app>