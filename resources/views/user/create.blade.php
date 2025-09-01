<x-layouts.app title="Tambah User Baru">
    <!-- Overlay untuk tutup sidebar saat klik di luar -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar SDM -->
    <x-sidebar.sdm />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0 transition-all duration-300" id="main-content">
        <div class="container mx-auto max-w-full px-4 sm:px-6 lg:px-8">
            <!-- Form Tambah User -->
            <div class="max-w-xl mx-auto bg-white p-6 shadow rounded-lg">
                <h2 class="text-xl font-bold mb-6 text-gray-800">Tambah User Baru</h2>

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

                <form method="POST" action="{{ route('user.store') }}" id="user-form">
                    @csrf

                    <!-- User ID -->
                    <div class="mb-4">
                        <label for="user_id" class="block font-semibold mb-1 text-gray-700">User ID</label>
                        <input
                            type="text"
                            id="user_id"
                            name="user_id"
                            value="{{ old('user_id') }}"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required
                        >
                    </div>

                    <!-- Nama -->
                    <div class="mb-4">
                        <label for="nama" class="block font-semibold mb-1 text-gray-700">Nama</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama') }}"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required
                        >
                    </div>

                    <!-- Tanggal Lahir (YYYY-MM-DD) -->
                    <div class="mb-4">
                        <label for="tanggal_lahir" class="block font-semibold mb-1 text-gray-700">Tanggal Lahir</label>
                        <input
                            type="date"
                            id="tanggal_lahir"
                            name="tanggal_lahir"
                            value="{{ old('tanggal_lahir') }}"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required
                        >
                        <small class="text-gray-500">Format: DD-MM-YYYY (contoh: 05-01-2005)</small>
                    </div>

                    <!-- Role -->
                    <div class="mb-6">
                        <label for="role" class="block font-semibold mb-1 text-gray-700">Role</label>
                        <select
                            id="role"
                            name="role"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required
                        >
                            <option value="">-- Pilih Role --</option>
                            <option value="peserta" {{ old('role') == 'peserta' ? 'selected' : '' }}>Peserta</option>
                            <option value="sdm" {{ old('role') == 'sdm' ? 'selected' : '' }}>SDM</option>
                        </select>
                    </div>

                    <!-- Divisi -->
                    <div class="mb-4">
                        <label for="divisi" class="block font-semibold mb-1 text-gray-700">Divisi</label>
                        <select
                            id="divisi"
                            name="divisi"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            onchange="toggleCustomDivisi(this)"
                            required
                        >
                            <option value="">-- Pilih Divisi --</option>
                            <option value="Arsip" {{ old('divisi') == 'Arsip' ? 'selected' : '' }}>Arsip</option>
                            <option value="HSSE" {{ old('divisi') == 'HSSE' ? 'selected' : '' }}>HSSE</option>
                            <option value="KBL" {{ old('divisi') == 'KBL' ? 'selected' : '' }}>KBL</option>
                            <option value="Keuangan" {{ old('divisi') == 'Keuangan' ? 'selected' : '' }}>Keuangan</option>
                            <option value="Komersial" {{ old('divisi') == 'Komersial' ? 'selected' : '' }}>Komersial</option>
                            <option value="SDM" {{ old('divisi') == 'SDM' ? 'selected' : '' }}>SDM (Sumber Daya Manusia)</option>
                            <option value="Sistem Informasi & Utilitas" {{ old('divisi') == 'Sistem Informasi & Utilitas' ? 'selected' : '' }}>Sistem Informasi & Utilitas</option>
                            <option value="admin" {{ old('divisi') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Lainnya" {{ old('divisi') == 'Lainnya' ? 'selected' : '' }}>Lainnya...</option>
                        </select>
                    </div>

                    <!-- Input untuk "Lainnya" -->
                    <div class="mb-4" id="custom-divisi-field" style="display: none;">
                        <label for="custom_divisi" class="block font-semibold mb-1 text-gray-700">Tulis Nama Divisi</label>
                        <input
                            type="text"
                            id="custom_divisi"
                            name="custom_divisi"
                            value="{{ old('custom_divisi') }}"
                            class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            placeholder="Masukkan nama divisi"
                        >
                    </div>

                    <script>
                        function toggleCustomDivisi(select) {
                            const field = document.getElementById('custom-divisi-field');
                            const input = document.getElementById('custom_divisi');
                            field.style.display = select.value === 'Lainnya' ? 'block' : 'none';
                            if (select.value === 'Lainnya') {
                                input.setAttribute('required', true);
                            } else {
                                input.removeAttribute('required');
                            }
                        }
                        document.addEventListener('DOMContentLoaded', function () {
                            const divisi = document.getElementById('divisi');
                            toggleCustomDivisi(divisi);
                        });
                    </script>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-end space-x-3 mt-6">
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
