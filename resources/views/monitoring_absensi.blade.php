<x-layouts.app title="Monitoring Absensi">
    <!-- Overlay -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar SDM -->
    <x-sidebar.sdm />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">
            <!-- Judul -->
            <h2 class="text-2xl font-semibold mb-4 text-gray-800">Monitoring Presensi</h2>

            <!-- Filter Real-Time -->
            <div class="mb-6 flex flex-col sm:flex-row gap-4 items-end">
                <!-- Search Nama -->
                <div class="w-full sm:w-1/3">
                    <label for="search-nama" class="block text-sm font-medium mb-1 text-gray-700">Cari Nama</label>
                    <input type="text" id="search-nama" placeholder="Masukkan nama..."
                           class="border rounded px-3 py-2 w-full focus:ring-blue-500 focus:border-blue-500 text-sm">
                </div>

                <!-- Filter Bulan -->
                <div class="w-full sm:w-1/3">
                    <label for="filter-bulan" class="block text-sm font-medium mb-1 text-gray-700">Pilih Bulan</label>
                    <select id="filter-bulan" class="border rounded px-3 py-2 w-full text-sm">
                        <option value="">Semua Bulan</option>
                        @for($i = 1; $i <= 12; $i++)
                            @php
                                $month = \Carbon\Carbon::create()->month($i);
                            @endphp
                            <option value="{{ $i }}">{{ $month->translatedFormat('F') }}</option>
                        @endfor
                    </select>
                </div>

                <!-- Filter Minggu -->
                <div class="w-full sm:w-1/3">
                    <label for="filter-minggu" class="block text-sm font-medium mb-1 text-gray-700">Pilih Minggu</label>
                    <select id="filter-minggu" class="border rounded px-3 py-2 w-full text-sm">
                        <option value="">Semua Minggu</option>
                        <option value="1">Minggu 1</option>
                        <option value="2">Minggu 2</option>
                        <option value="3">Minggu 3</option>
                        <option value="4">Minggu 4</option>
                        <option value="5">Minggu 5</option>
                    </select>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-wrap gap-3 mb-6">
                <!-- Tombol Print -->
                <button onclick="printTable('table-absensi')" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm font-medium">
                    🖨️ Print Data
                </button>

                <!-- Tombol Download CSV -->
                @if (request('bulan'))
                    <a href="{{ route('monitoring_absensi.download', ['bulan' => request('bulan')]) }}"
                       class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm font-medium">
                        📥 Download CSV
                    </a>
                @endif
            </div>

            <!-- Tabel -->
            <div class="overflow-x-auto" id="table-absensi">
                <table class="min-w-full table-auto border-collapse border border-gray-300 shadow-md rounded-lg">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">No</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Nama</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Divisi</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Tanggal</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Jam Masuk</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Jam Keluar</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Status Kedatangan</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Lokasi Masuk</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Lokasi Keluar</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Status</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($absensiList as $absen)
                            @php
                                $statusKedatangan = '-';
                                $warna = 'text-gray-500';

                                if ($absen->jam_masuk) {
                                    $waktuMasuk = \Carbon\Carbon::createFromFormat('H:i:s', $absen->jam_masuk);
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
                            <tr class="hover:bg-gray-50 transition" data-tanggal="{{ $absen->tanggal }}">
                                <td class="border px-4 py-3 text-sm">{{ $loop->iteration }}</td>
                                <td class="border px-4 py-3 text-sm">{{ $absen->user->nama ?? '-' }}</td>
                                <td class="border px-4 py-3 text-sm">{{ $absen->user->divisi ?? '-' }}</td>
                                <td class="border px-4 py-3 text-sm">{{ $absen->tanggal }}</td>
                                <td class="border px-4 py-3 text-sm">{{ $absen->jam_masuk ?? '-' }}</td>
                                <td class="border px-4 py-3 text-sm">{{ $absen->jam_keluar ?? '-' }}</td>
                                <td class="border px-4 py-3 text-sm">
                                    @if($absen->jam_masuk)
                                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $warna }}">
                                            {{ $statusKedatangan }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="border px-4 py-3 text-sm">{{ $absen->lokasi_checkin ?? '-' }}</td>
                                <td class="border px-4 py-3 text-sm">{{ $absen->lokasi_checkout ?? '-' }}</td>
                                <td class="border px-4 py-3 text-sm">
                                    @if ($absen->jam_masuk && $absen->jam_keluar)
                                        <span class="text-green-600 font-semibold">Lengkap</span>
                                    @elseif ($absen->jam_masuk)
                                        <span class="text-yellow-600 font-semibold">Belum Checkout</span>
                                    @else
                                        <span class="text-red-600 font-semibold">Belum Absen</span>
                                    @endif
                                </td>
                                <td class="border px-4 py-3 text-sm">
                                    <a href="{{ route('monitoring_absensi.detail', $absen->id) }}"
                                       class="text-blue-600 hover:underline">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4 text-sm text-gray-600">
                                    Tidak ada data presensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Script: Filter, Print, dan Toggle Sidebar -->
    <script>
        // Fungsi: Print Tabel (versi diperbaiki)
        function printTable(id) {
            const table = document.getElementById(id).innerHTML;
            const title = 'Laporan Monitoring Presensi';
            const currentDate = new Date().toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });

            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html lang="id">
                <head>
                    <meta charset="UTF-8">
                    <title>Print - ${title}</title>
                    <style>
                        body {
                            font-family: 'Arial', sans-serif;
                            padding: 20px;
                            color: #333;
                        }
                        .header {
                            text-align: center;
                            margin-bottom: 20px;
                        }
                        .header h2 {
                            margin: 0;
                            font-size: 1.5rem;
                            color: #1f2937;
                        }
                        .header p {
                            margin: 5px 0;
                            color: #6b7280;
                            font-size: 0.9rem;
                        }
                        table {
                            width: 100%;
                            border-collapse: collapse;
                            margin-top: 20px;
                            font-size: 0.8rem;
                        }
                        th, td {
                            border: 1px solid #ccc;
                            padding: 6px 8px;
                            text-align: left;
                        }
                        th {
                            background-color: #f1f1f1;
                            font-weight: bold;
                        }
                        .badge {
                            padding: 2px 6px;
                            border-radius: 4px;
                            font-size: 0.7rem;
                            display: inline-block;
                        }
                        .bg-green-100 { background-color: #ecfdf5; }
                        .text-green-800 { color: #065f46; }
                        .bg-red-100 { background-color: #fee2e2; }
                        .text-red-800 { color: #991b1b; }
                        .text-gray-400 { color: #9ca3af; }
                        .text-green-600 { color: #059669; }
                        .text-yellow-600 { color: #d97706; }
                        .text-red-600 { color: #dc2626; }
                        .font-semibold { font-weight: 600; }

                        @media print {
                            @page {
                                margin: 1cm;
                                size: landscape;
                            }
                            body {
                                -webkit-print-color-adjust: exact;
                                print-color-adjust: exact;
                            }
                            /* Pastikan header muncul di setiap halaman */
                            thead {
                                display: table-header-group;
                            }
                            /* Hindari pemotongan tabel */
                            table {
                                page-break-inside: avoid;
                            }
                            tr {
                                page-break-inside: avoid;
                                page-break-after: auto;
                            }
                            th, td {
                                page-break-inside: avoid;
                            }
                        }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h2>${title}</h2>
                        <p>Dicetak pada: ${currentDate}</p>
                    </div>
                    <table>
                        <thead>
                            ${document.querySelector('#table-absensi thead').outerHTML}
                        </thead>
                        <tbody>
                            ${document.querySelector('#table-absensi tbody').outerHTML}
                        </tbody>
                    </table>
                    <script>
                        setTimeout(() => {
                            window.print();
                            // window.close(); // Opsional: tutup setelah print
                        }, 500);
                    <\/script>
                </body>
                </html>
            `);
        }

        // Fungsi: Filter Tabel (Nama, Bulan, Minggu)
        function filterTable() {
            const table = document.getElementById('table-absensi');
            const tbody = table.querySelector('tbody');
            const rows = tbody.querySelectorAll('tr');

            const namaFilter = document.getElementById('search-nama').value.toLowerCase();
            const bulanFilter = document.getElementById('filter-bulan').value;
            const mingguFilter = document.getElementById('filter-minggu').value;

            function getWeekOfMonth(dateStr) {
                const date = new Date(dateStr);
                const firstDayOfMonth = new Date(date.getFullYear(), date.getMonth(), 1);
                const offset = firstDayOfMonth.getDay(); // 0 (Minggu) - 6 (Sabtu)
                return Math.ceil((date.getDate() + offset) / 7);
            }

            rows.forEach(row => {
                const nama = row.cells[1].innerText.toLowerCase();
                const tanggal = row.getAttribute('data-tanggal');
                const date = new Date(tanggal);
                const month = date.getMonth() + 1;

                let show = true;

                if (namaFilter && !nama.includes(namaFilter)) show = false;
                if (bulanFilter && month != bulanFilter) show = false;
                if (mingguFilter) {
                    const week = getWeekOfMonth(tanggal);
                    if (week != mingguFilter) show = false;
                }

                row.style.display = show ? '' : 'none';
            });
        }

        // Event Listener untuk filter
        document.getElementById('search-nama').addEventListener('input', filterTable);
        document.getElementById('filter-bulan').addEventListener('change', filterTable);
        document.getElementById('filter-minggu').addEventListener('change', filterTable);

        // Toggle Sidebar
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