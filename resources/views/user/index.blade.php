<x-layouts.app> 
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar SDM -->
    <x-sidebar.sdm />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Kelola User</h2>
                <a href="{{ route('user.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    + Tambah User
                </a>
            </div>

            {{-- Notifikasi Sukses --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4 border border-green-300">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Tabel User --}}
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border border-gray-300 rounded overflow-hidden text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="p-3 border">User ID</th>
                            <th class="p-3 border">Nama</th>
                            <th class="p-3 border">Tanggal Lahir</th>
                            <th class="p-3 border">Email</th>
                            <th class="p-3 border">No HP</th>
                            <th class="p-3 border">Role</th>
                            <th class="p-3 border">Divisi</th>
                            <th class="p-3 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-800">
                        @foreach($users as $user)
                            <tr class="border-t hover:bg-gray-50 transition">
                                <td class="p-3 border">{{ $user->user_id }}</td>
                                <td class="p-3 border">{{ $user->nama }}</td>
                                <td class="p-3 border">{{ \Carbon\Carbon::parse($user->tanggal_lahir)->format('d-m-Y') }}</td>
                                <td class="p-3 border">{{ $user->email }}</td>
                                <td class="p-3 border">{{ $user->no_hp }}</td>
                                <td class="p-3 border capitalize">{{ $user->role }}</td>
                                <td class="p-3 border">{{ $user->divisi }}</td>
                                <td class="p-3 border space-y-1">
                                    <a href="{{ route('user.edit', $user->id) }}" class="text-blue-600 hover:underline block">Edit</a>

                                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus user ini?')" class="text-red-600 hover:underline block">
                                            Hapus
                                        </button>
                                    </form>

                                    {{-- Reset password (satu-satunya opsi) --}}
                                    <form action="{{ route('user.reset-password', $user->id) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('Reset password user ini ke default (password123)?')">
                                        @csrf
                                        <button type="submit" class="text-yellow-600 hover:underline block">
                                            Reset Password
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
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
