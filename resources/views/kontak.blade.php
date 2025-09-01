<x-layouts.app title="Kelola Pesan Kontak">
    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar SDM -->
    <x-sidebar.sdm />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">
            <!-- Notifikasi -->
            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4 border border-green-300">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Judul -->
            <h2 class="text-2xl font-semibold mb-6 text-gray-800 text-center">Daftar Pesan Kontak</h2>

            <!-- Tabel Kontak -->
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse border border-gray-300 shadow-md rounded-lg">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">No</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Nama</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Email</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Pesan</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Tanggal</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Status</th>
                            <th class="border px-4 py-3 text-sm font-medium text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kontaks as $kontak)
                            <tr class="hover:bg-gray-50 transition {{ $kontak->sudah_ditanggapi ? 'bg-gray-50' : 'bg-white' }}">
                                <td class="border px-4 py-3 text-sm text-center">{{ $loop->iteration }}</td>
                                <td class="border px-4 py-3 text-sm">{{ $kontak->nama }}</td>
                                <td class="border px-4 py-3 text-sm">{{ $kontak->email }}</td>
                                <td class="border px-4 py-3 text-sm">{{ Str::limit($kontak->pesan, 60) }}</td>
                                <td class="border px-4 py-3 text-sm">{{ $kontak->created_at->format('d M Y H:i') }}</td>
                                <td class="border px-4 py-3 text-sm">
                                    @if($kontak->sudah_ditanggapi)
                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">
                                            Sudah Dikerjakan
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full font-medium">
                                            Belum Ditanggapi
                                        </span>
                                    @endif
                                </td>
                                <td class="border px-4 py-3 text-sm text-center space-x-2">
                                    <!-- Tandai Sudah Dikerjakan -->
                                    @if(!$kontak->sudah_ditanggapi)
                                        <form action="{{ route('kontak.tandai', $kontak->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit"
                                                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-1 px-3 rounded text-xs">
                                                Tandai Selesai
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('kontak.batal_tandai', $kontak->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit"
                                                    class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Hapus -->
                                    <form action="{{ route('kontak.destroy', $kontak->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus pesan dari {{ $kontak->nama }}?')"
                                                class="bg-red-600 hover:bg-red-700 text-white font-medium py-1 px-3 rounded text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-600">
                                    Tidak ada pesan kontak.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $kontaks->links() }}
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