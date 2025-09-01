<x-layouts.app title="Izin & Cuti">
    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar -->
    <x-sidebar.magang />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">

            <!-- Tombol Kembali -->
            <div class="mb-6">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition duration-200 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 group-hover:-translate-x-1 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>

            <!-- Header -->
            <section class="bg-white rounded-xl shadow-md p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Izin & Cuti</h1>
                        <p class="text-gray-500">Kelola pengajuan izin dan cuti Anda</p>
                    </div>
                    <a href="{{ route('izin.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition flex items-center justify-center">
                        <i class="fas fa-plus mr-2"></i> Ajukan Izin
                    </a>
                </div>
            </section>

            <!-- Summary Cards -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Cuti Tahunan -->
                <div class="bg-green-100 p-6 rounded-xl flex items-center space-x-4 shadow-sm">
                    <div class="text-green-600 text-3xl">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Cuti Tahunan</p>
                        <p class="text-lg font-bold text-gray-800">
                            {{ $kuota['cuti_tahunan']['used'] }}/{{ $kuota['cuti_tahunan']['total'] }}
                            <span class="text-sm font-normal text-gray-600">hari tersisa</span>
                        </p>
                    </div>
                </div>

                <!-- Izin Pribadi -->
                <div class="bg-blue-100 p-6 rounded-xl flex items-center space-x-4 shadow-sm">
                    <div class="text-blue-600 text-3xl">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Izin Pribadi</p>
                        <p class="text-lg font-bold text-gray-800">
                            {{ $kuota['izin_pribadi']['used'] }}/{{ $kuota['izin_pribadi']['total'] }}
                            <span class="text-sm font-normal text-gray-600">hari terpakai</span>
                        </p>
                    </div>
                </div>

                <!-- Izin Sakit -->
                <div class="bg-red-100 p-6 rounded-xl flex items-center space-x-4 shadow-sm">
                    <div class="text-red-600 text-3xl">
                        <i class="fas fa-notes-medical"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Izin Sakit</p>
                        <p class="text-lg font-bold text-gray-800">
                            {{ $kuota['sakit']['used'] }}
                            <span class="text-sm font-normal text-gray-600">hari terpakai</span>
                        </p>
                    </div>
                </div>
            </section>

            <!-- Riwayat Pengajuan -->
            <section class="bg-white rounded-xl shadow-md p-6">
                <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-5 gap-3">
                    <h2 class="text-xl font-bold text-gray-800">Riwayat Pengajuan</h2>

                    <!-- Filter -->
                    <form method="GET" action="{{ route('izin.index') }}" class="flex flex-wrap gap-2">
                        <select name="status" class="border border-gray-300 rounded px-3 py-1.5 text-sm">
                            <option value="">Semua Status</option>
                            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                        <button type="submit" class="bg-blue-600 text-white px-3 py-1.5 rounded text-sm hover:bg-blue-700 transition">
                            Filter
                        </button>
                        @if(request()->has('status'))
                            <a href="{{ route('izin.index') }}" class="text-sm text-gray-600 hover:underline">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                @if($izinList->isEmpty())
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-inbox text-5xl opacity-50 mb-3"></i>
                        <p class="text-lg font-medium">Belum ada pengajuan izin.</p>
                        <p class="text-sm">Ajukan izin untuk memulai.</p>
                        <a href="{{ route('izin.create') }}" class="mt-3 inline-block bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 text-sm">
                            + Ajukan Izin
                        </a>
                    </div>
                @else
                    <div class="space-y-5">
                        @foreach($izinList as $izin)
                            @php
                                $warnaBorder = match($izin->jenis_izin) {
                                    'sakit' => 'border-red-400',
                                    'izin_pribadi' => 'border-yellow-400',
                                    'cuti_tahunan' => 'border-blue-400',
                                    default => 'border-gray-400'
                                };

                                $warnaBg = match($izin->status) {
                                    'disetujui' => 'bg-green-50',
                                    'ditolak' => 'bg-red-50',
                                    default => 'bg-yellow-50'
                                };

                                $warnaStatus = match($izin->status) {
                                    'disetujui' => 'bg-green-500',
                                    'ditolak' => 'bg-red-500',
                                    'menunggu' => 'bg-yellow-500',
                                    default => 'bg-gray-500'
                                };
                            @endphp

                            <div class="border-l-4 {{ $warnaBorder }} pl-5 py-5 {{ $warnaBg }} rounded-r-lg transition hover:shadow">
                                <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-2">
                                    <div class="flex flex-wrap gap-2">
                                        <span class="px-2.5 py-1 bg-gray-800 text-white text-xs font-medium rounded-full">
                                            {{ ucfirst(str_replace('_', ' ', $izin->jenis_izin)) }}
                                        </span>
                                        <span class="px-2.5 py-1 {{ $warnaStatus }} text-white text-xs font-medium rounded-full">
                                            {{ ucfirst($izin->status) }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 whitespace-nowrap">
                                        Diajukan: {{ \Carbon\Carbon::parse($izin->created_at)->format('d/m/Y') }}
                                    </p>
                                </div>

                                <p class="mt-3 text-sm text-gray-800">
                                    <strong>Periode:</strong>
                                    {{ \Carbon\Carbon::parse($izin->tanggal_mulai)->format('d/m/Y') }}
                                    –
                                    {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->format('d/m/Y') }}
                                    ({{ \Carbon\Carbon::parse($izin->tanggal_mulai)->diffInDays($izin->tanggal_selesai) + 1 }} hari)
                                </p>

                                <p class="text-sm text-gray-600 mt-1">Alasan: {{ $izin->alasan }}</p>

                                <!-- Bukti Dokumen -->
                                @if($izin->bukti)
                                    <p class="text-sm text-gray-600 mt-2">
                                        <strong>Bukti:</strong>
                                        <a href="{{ asset('storage/' . $izin->bukti) }}" target="_blank" class="text-blue-500 hover:underline ml-1">
                                            <i class="fas fa-file-pdf mr-1"></i> Lihat Dokumen
                                        </a>
                                    </p>
                                @endif

                                <!-- Status Disetujui -->
                                @if($izin->status === 'disetujui')
                                    <p class="text-sm text-green-600 mt-2">
                                        ✅ Disetujui oleh Admin pada {{ \Carbon\Carbon::parse($izin->updated_at)->format('d/m/Y') }}
                                    </p>
                                @endif

                                <!-- Tombol Aksi -->
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @if($izin->status === 'menunggu')
                                        <a href="{{ route('izin.edit', $izin->id) }}"
                                           class="text-xs bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded transition flex items-center">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </a>
                                        <form action="{{ route('izin.destroy', $izin->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-xs bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded transition flex items-center"
                                                    onclick="return confirm('Yakin ingin membatalkan pengajuan ini?')">
                                                <i class="fas fa-times mr-1"></i> Batalkan
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Tombol Lihat Detail (Modal) -->
                                    <a href="#"
                                       onclick="tampilkanDetail({{ json_encode([
                                           'nama' => $izin->user->nama ?? 'Tidak diketahui',
                                           'jenis_izin' => $izin->jenis_izin,
                                           'tanggal_mulai' => $izin->tanggal_mulai,
                                           'tanggal_selesai' => $izin->tanggal_selesai,
                                           'alasan' => $izin->alasan,
                                           'status' => $izin->status,
                                           'durasi' => \Carbon\Carbon::parse($izin->tanggal_mulai)->diffInDays($izin->tanggal_selesai) + 1
                                       ]) }})"
                                       class="text-xs text-blue-600 hover:text-blue-800 hover:underline flex items-center transition">
                                        <i class="fas fa-eye mr-1"></i> Lihat Detail
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Paginasi -->
                    <div class="mt-6">
                        {{ $izinList->links('vendor.pagination.tailwind') }}
                    </div>
                @endif
            </section>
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

        // Fungsi Modal Detail
        function tampilkanDetail(data) {
            document.getElementById('detail-nama').textContent = data.nama;
            document.getElementById('detail-jenis').textContent = formatJenis(data.jenis_izin);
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

            document.getElementById('detailModal').classList.remove('hidden');
        }

        function tutupModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Format jenis izin
        function formatJenis(jenis) {
            return jenis.split('_').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');
        }

        // Format tanggal (YYYY-MM-DD → 13 Agustus 2025)
        function formatTanggal(tanggal) {
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            return new Date(tanggal).toLocaleDateString('id-ID', options);
        }
    </script>
</x-layouts.app>