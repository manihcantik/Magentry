<x-layouts.app title="Edit Izin">
    <!-- Overlay -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>

    <!-- Header -->
    <x-header />

    <!-- Sidebar -->
    <x-sidebar.magang />

    <!-- Main Content -->
    <main class="flex-1 p-6 ml-0" id="main-content">
        <div class="container mx-auto max-w-2xl">
            <!-- Tombol Kembali -->
            <div class="mb-6">
                <a href="{{ route('izin.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
                    ← Kembali
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Pengajuan Izin</h1>

                <!-- Form Edit -->
                <form action="{{ route('izin.update', $izin) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Jenis Izin -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Jenis Izin</label>
                        <select name="jenis_izin" class="w-full border border-gray-300 rounded px-3 py-2" required>
                            <option disabled>Pilih jenis izin</option>
                            <option value="sakit" {{ $izin->jenis_izin == 'sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="izin_pribadi" {{ $izin->jenis_izin == 'izin_pribadi' ? 'selected' : '' }}>Izin Pribadi</option>
                            <option value="cuti_tahunan" {{ $izin->jenis_izin == 'cuti_tahunan' ? 'selected' : '' }}>Cuti Tahunan</option>
                        </select>
                    </div>

                    <!-- Tanggal Mulai -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" value="{{ $izin->tanggal_mulai }}"
                               class="w-full border border-gray-300 rounded px-3 py-2" required>
                    </div>

                    <!-- Tanggal Selesai -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" value="{{ $izin->tanggal_selesai }}"
                               class="w-full border border-gray-300 rounded px-3 py-2" required>
                    </div>

                    <!-- Alasan -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-2">Alasan</label>
                        <textarea name="alasan" rows="4" class="w-full border border-gray-300 rounded px-3 py-2"
                                  placeholder="Tuliskan alasan izin..." required>{{ $izin->alasan }}</textarea>
                    </div>

                    <!-- Tombol -->
                    <div class="flex space-x-3">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            Perbarui Pengajuan
                        </button>
                        <a href="{{ route('izin.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Script Toggle Sidebar -->
    <script>
        // (Copy dari layout lain jika perlu)
    </script>
</x-layouts.app>