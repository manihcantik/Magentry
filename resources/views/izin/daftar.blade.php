<x-layouts.app title="Manajemen Izin - SDM">
    <!-- Overlay -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar SDM -->
    <x-sidebar.sdm />

    <!-- Main Content -->
    <main class="flex-1 p-4 sm:p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-2 sm:px-4 lg:px-8">
            <h2 class="text-xl sm:text-2xl font-semibold text-gray-800 mb-4 sm:mb-6">History Izin Peserta Magang</h2>

            <!-- Tabs Navigation -->
            <div class="border-b mb-6 overflow-x-auto whitespace-nowrap">
                <nav class="-mb-px flex space-x-6 sm:space-x-8">
                    <button id="tab-aktif"
                            onclick="switchTab('aktif')"
                            class="tab-button border-b-2 border-blue-500 text-blue-600 font-medium pb-2 px-1 text-sm sm:text-base">
                        Izin Aktif Bulan Ini
                    </button>
                    <button id="tab-ditolak"
                            onclick="switchTab('ditolak')"
                            class="tab-button border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium pb-2 px-1 text-sm sm:text-base">
                        Permohonan Izin Ditolak
                    </button>
                </nav>
            </div>

            <!-- Izin Aktif -->
            <div id="aktif" class="scroll-mt-28 sm:scroll-mt-32 mb-10">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-3 gap-2">
                    <h3 class="text-lg font-semibold text-gray-800">📋 Izin Aktif</h3>
                    @if(!$izinAktifBulanIni->isEmpty())
                        <button onclick="printTable('table-aktif')" class="text-sm px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 w-full sm:w-auto text-center">
                            🖨️ Print
                        </button>
                    @endif
                </div>

                <!-- Filter -->
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 mb-4">
                    <input type="text" placeholder="Cari nama..." oninput="filterTable('table-aktif')" class="filter-nama px-3 py-2 border rounded w-full text-sm">
                    <select onchange="filterTable('table-aktif')" class="filter-bulan px-3 py-2 border rounded w-full sm:w-1/3 text-sm">
                        <option value="">Pilih Bulan</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}">{{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}</option>
                        @endfor
                    </select>
                    <select onchange="filterTable('table-aktif')" class="filter-minggu px-3 py-2 border rounded w-full sm:w-1/3 text-sm">
                        <option value="">Pilih Minggu</option>
                        <option value="1">Minggu 1</option>
                        <option value="2">Minggu 2</option>
                        <option value="3">Minggu 3</option>
                        <option value="4">Minggu 4</option>
                    </select>
                </div>

                <div id="table-aktif" class="overflow-x-auto bg-white rounded shadow p-3 sm:p-4">
                    @if($izinAktifBulanIni->isEmpty())
                        <p class="text-gray-500 italic text-sm">Tidak ada izin aktif bulan ini.</p>
                    @else
                        <table class="min-w-full table-auto text-xs sm:text-sm">
                            <thead>
                                <tr class="bg-gray-100 text-left text-xs sm:text-sm">
                                    <th class="px-2 py-1.5 sm:px-4 sm:py-2">Nama</th>
                                    <th class="px-2 py-1.5 sm:px-4 sm:py-2">Alasan</th>
                                    <th class="px-2 py-1.5 sm:px-4 sm:py-2">Tgl Mulai</th>
                                    <th class="px-2 py-1.5 sm:px-4 sm:py-2">Tgl Selesai</th>
                                    <th class="px-2 py-1.5 sm:px-4 sm:py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($izinAktifBulanIni as $izin)
                                    <tr class="border-t text-xs sm:text-sm">
                                        <td class="px-2 py-1.5 sm:px-4 sm:py-2">{{ $izin->user->nama }}</td>
                                        <td class="px-2 py-1.5 sm:px-4 sm:py-2">{{ $izin->alasan }}</td>
                                        <td class="px-2 py-1.5 sm:px-4 sm:py-2" data-tanggal="{{ $izin->tanggal_mulai }}">
                                            {{ \Carbon\Carbon::parse($izin->tanggal_mulai)->translatedFormat('d M') }}
                                        </td>
                                        <td class="px-2 py-1.5 sm:px-4 sm:py-2" data-tanggal="{{ $izin->tanggal_selesai }}">
                                            {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->translatedFormat('d M') }}
                                        </td>
                                        <td class="px-2 py-1.5 sm:px-4 sm:py-2 text-green-600 font-semibold">{{ ucfirst($izin->status) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            <!-- Permohonan Izin Ditolak -->
            <div id="ditolak" class="scroll-mt-28 sm:scroll-mt-32 mb-10">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-3 gap-2">
                    <h3 class="text-lg font-semibold text-gray-800">Permohonan Ditolak</h3>
                    @if(!$permohonanDitolak->isEmpty())
                        <button onclick="printTable('table-ditolak')" class="text-sm px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 w-full sm:w-auto text-center">
                            🖨️ Print
                        </button>
                    @endif
                </div>

                <!-- Filter -->
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 mb-4">
                    <input type="text" placeholder="Cari nama..." oninput="filterTable('table-ditolak')" class="filter-nama px-3 py-2 border rounded w-full text-sm">
                    <select onchange="filterTable('table-ditolak')" class="filter-bulan px-3 py-2 border rounded w-full sm:w-1/3 text-sm">
                        <option value="">Pilih Bulan</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}">{{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}</option>
                        @endfor
                    </select>
                    <select onchange="filterTable('table-ditolak')" class="filter-minggu px-3 py-2 border rounded w-full sm:w-1/3 text-sm">
                        <option value="">Pilih Minggu</option>
                        <option value="1">Minggu 1</option>
                        <option value="2">Minggu 2</option>
                        <option value="3">Minggu 3</option>
                        <option value="4">Minggu 4</option>
                    </select>
                </div>

                <div id="table-ditolak" class="overflow-x-auto bg-white rounded shadow p-3 sm:p-4">
                    @if($permohonanDitolak->isEmpty())
                        <p class="text-gray-500 italic text-sm">Tidak ada permohonan izin yang ditolak.</p>
                    @else
                        <table class="min-w-full table-auto text-xs sm:text-sm">
                            <thead>
                                <tr class="bg-gray-100 text-left text-xs sm:text-sm">
                                    <th class="px-2 py-1.5 sm:px-4 sm:py-2">Nama</th>
                                    <th class="px-2 py-1.5 sm:px-4 sm:py-2">Alasan</th>
                                    <th class="px-2 py-1.5 sm:px-4 sm:py-2">Tgl Mulai</th>
                                    <th class="px-2 py-1.5 sm:px-4 sm:py-2">Tgl Selesai</th>
                                    <th class="px-2 py-1.5 sm:px-4 sm:py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permohonanDitolak as $izin)
                                    <tr class="border-t text-xs sm:text-sm">
                                        <td class="px-2 py-1.5 sm:px-4 sm:py-2">{{ $izin->user->nama }}</td>
                                        <td class="px-2 py-1.5 sm:px-4 sm:py-2">{{ $izin->alasan }}</td>
                                        <td class="px-2 py-1.5 sm:px-4 sm:py-2" data-tanggal="{{ $izin->tanggal_mulai }}">
                                            {{ \Carbon\Carbon::parse($izin->tanggal_mulai)->translatedFormat('d M') }}
                                        </td>
                                        <td class="px-2 py-1.5 sm:px-4 sm:py-2" data-tanggal="{{ $izin->tanggal_selesai }}">
                                            {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->translatedFormat('d M') }}
                                        </td>
                                        <td class="px-2 py-1.5 sm:px-4 sm:py-2 text-red-600 font-semibold">{{ ucfirst($izin->status) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <!--  SATU SCRIPT YANG MEMUAT SEMUANYA -->
    <script>
        // Fungsi 1: Scroll ke bagian tertentu
        function scrollToSection(id) {
            const el = document.getElementById(id);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        // Fungsi 2: Print tabel
        function printTable(id) {
            const table = document.getElementById(id).innerHTML;
            const original = document.body.innerHTML;
            document.body.innerHTML = `
                <style>
                    body { font-family: Arial, sans-serif; padding: 20px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f1f1f1; }
                    h2 { color: #333; }
                    @media print { body { -webkit-print-color-adjust: exact; } }
                </style>
                <h2>${id === 'table-aktif' ? 'Izin Aktif Bulan Ini' : 'Permohonan Izin Ditolak'}</h2>
                <div>${table}</div>
            `;
            window.print();
            document.body.innerHTML = original;
            location.reload();
        }

        // Fungsi 3: Filter tabel
        function filterTable(tableId) {
            const tableElement = document.getElementById(tableId);
            if (!tableElement) return;
            const tbody = tableElement.querySelector('tbody');
            if (!tbody) return;
            const rows = tbody.querySelectorAll('tr');
            const container = tableElement.previousElementSibling;
            const namaInput = container.querySelector('.filter-nama').value.toLowerCase();
            const bulanInput = container.querySelector('.filter-bulan').value;
            const mingguInput = container.querySelector('.filter-minggu').value;

            rows.forEach(row => {
                const nama = row.cells[0].innerText.toLowerCase();
                const tanggalMulai = row.cells[2].getAttribute('data-tanggal');
                const date = new Date(tanggalMulai);
                const day = date.getDate();
                const month = date.getMonth() + 1;

                let show = true;
                if (namaInput && !nama.includes(namaInput)) show = false;
                if (bulanInput && month != bulanInput) show = false;
                if (mingguInput) {
                    const week = Math.ceil(day / 7);
                    if (week != mingguInput) show = false;
                }
                row.style.display = show ? '' : 'none';
            });
        }

        // Fungsi 4: Ganti tab & pindahkan garis biru
        function switchTab(tabId) {
            // Hapus kelas aktif dari semua tab
            const tabs = document.querySelectorAll('.tab-button');
            tabs.forEach(tab => {
                tab.classList.remove('border-blue-500', 'text-blue-600');
                tab.classList.add('border-transparent', 'text-gray-500');
            });

            // Tambahkan kelas aktif ke tab yang dipilih
            const activeTab = document.getElementById(`tab-${tabId}`);
            if (activeTab) {
                activeTab.classList.remove('border-transparent', 'text-gray-500');
                activeTab.classList.add('border-blue-500', 'text-blue-600');
            }

            // Scroll ke konten
            scrollToSection(tabId);
        }

        // Fungsi 5: Toggle Sidebar
        document.addEventListener('DOMContentLoaded', () => {
            console.log('DOM siap dimuat');

            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebar-toggle');
            const overlay = document.getElementById('overlay');
            const mainContent = document.getElementById('main-content');

            console.log('sidebar:', sidebar);
            console.log('toggleBtn:', toggleBtn);
            console.log('overlay:', overlay);

            if (!sidebar || !toggleBtn || !overlay) {
                console.error('❌ ID elemen tidak ditemukan. Periksa komponen Blade.');
                return;
            }

            toggleBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                console.log('✅ Tombol hamburger diklik!');
                sidebar.classList.remove('-translate-x-full');
                overlay.style.display = 'block';
                mainContent.style.filter = 'blur(2px)';
            });

            overlay.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                overlay.style.display = 'none';
                mainContent.style.filter = 'none';
            });
        });
    </script>
</x-layouts.app>