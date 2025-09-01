<x-layouts.app title="Edit User">
    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar SDM -->
    <x-sidebar.sdm />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">
            <div class="max-w-xl mx-auto bg-white p-6 shadow rounded-lg">
                <h2 class="text-xl font-bold mb-6 text-gray-800">Edit User</h2>

                <!-- Tampilkan error jika ada -->
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-300 text-red-700 p-3 rounded mb-6">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('user.update', $user->id) }}">
                    @csrf
                    @method('PUT')

                    <!-- User ID (readonly) -->
                    <div class="mb-4">
                        <label class="block font-semibold mb-1 text-gray-700">User ID</label>
                        <input type="text" value="{{ $user->user_id }}" class="w-full border p-2 rounded-lg bg-gray-100" readonly>
                    </div>

                    <!-- Nama -->
                    <div class="mb-4">
                        <label class="block font-semibold mb-1 text-gray-700">Nama</label>
                        <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="mb-4">
                        <label class="block font-semibold mb-1 text-gray-700">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}" class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label class="block font-semibold mb-1 text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- No HP -->
                    <div class="mb-4">
                        <label class="block font-semibold mb-1 text-gray-700">No HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Role -->
                    <div class="mb-4">
                        <label class="block font-semibold mb-1 text-gray-700">Role</label>
                        <select name="role" class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="peserta" {{ $user->role === 'peserta' ? 'selected' : '' }}>Peserta</option>
                            <option value="sdm" {{ $user->role === 'sdm' ? 'selected' : '' }}>SDM</option>
                        </select>
                    </div>

                    <!-- Divisi -->
                    <div class="mb-4">
                        <label class="block font-semibold mb-1 text-gray-700">Divisi</label>
                        @php
                            $divisiList = ['Arsip', 'HSSE', 'KBL', 'Keuangan', 'Komersial', 'SDM', 'Sistem Informasi & Utilitas', 'admin'];
                            $isCustomDivisi = !in_array($user->divisi, $divisiList);
                        @endphp
                        <select name="divisi" id="divisi" class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" onchange="toggleCustomDivisi(this)">
                            <option value="">-- Pilih Divisi --</option>
                            @foreach($divisiList as $div)
                                <option value="{{ $div }}" {{ $user->divisi === $div ? 'selected' : '' }}>{{ $div }}</option>
                            @endforeach
                            <option value="lainnya" {{ $isCustomDivisi ? 'selected' : '' }}>Lainnya...</option>
                        </select>
                    </div>

                    <!-- Input Divisi Kustom -->
                    <div class="mb-4" id="custom-divisi-field" style="{{ $isCustomDivisi ? '' : 'display:none;' }}">
                        <label class="block font-semibold mb-1 text-gray-700">Tulis Nama Divisi</label>
                        <input
                            type="text"
                            name="custom_divisi"
                            id="custom_divisi"
                            class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            value="{{ $isCustomDivisi ? $user->divisi : '' }}"
                            placeholder="Masukkan nama divisi"
                        >
                    </div>

                    <script>
                        function toggleCustomDivisi(select) {
                            const customDivisi = document.getElementById('custom-divisi-field');
                            const customInput = document.getElementById('custom_divisi');

                            if (select.value === 'lainnya') {
                                customDivisi.style.display = 'block';
                                customInput.required = true;
                            } else {
                                customDivisi.style.display = 'none';
                                customInput.required = false;
                            }
                        }

                        document.addEventListener('DOMContentLoaded', function () {
                            const selectedValue = document.getElementById('divisi').value;
                            if (selectedValue === 'lainnya') {
                                toggleCustomDivisi(document.getElementById('divisi'));
                            }
                        });
                    </script>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('user.index') }}"
                           class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-medium">
                            Batal
                        </a>
                        <button
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium"
                        >
                            Simpan
                        </button>
                    </div>
                </form>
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
