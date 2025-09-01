<x-layouts.app>
    <div class="max-w-xl mx-auto mt-10 bg-white p-6 shadow rounded">

        <!-- Tombol Kembali -->
        <div class="mb-6">
            <a href="{{ auth()->user()->role === 'sdm' ? route('dashboard.sdm') : route('dashboard') }}"
               class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition duration-200 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 group-hover:-translate-x-1 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

        <!-- Judul -->
        <h2 class="text-2xl font-bold mb-4 text-center">Profil Saya</h2>

        <!-- Notifikasi -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form Profil -->
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div class="mb-4">
                <label class="block mb-1">Nama</label>
                <input type="text" name="nama" value="{{ old('nama', auth()->user()->nama) }}" class="w-full border px-3 py-2 rounded" required>
                @error('nama') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="w-full border px-3 py-2 rounded" required>
                @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <!-- No HP -->
            <div class="mb-4">
                <label class="block mb-1">No HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp) }}" class="w-full border px-3 py-2 rounded">
                @error('no_hp') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <!-- Tanggal Lahir -->
            <div class="mb-4">
                <label class="block mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', auth()->user()->tanggal_lahir) }}" class="w-full border px-3 py-2 rounded">
                @error('tanggal_lahir') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <hr class="my-4">

            <!-- Ganti Password -->
            <h3 class="font-semibold mb-2">Ganti Password (Opsional)</h3>

            <!-- Password Lama -->
            <div class="mb-4">
                <label class="block mb-1">Password Lama</label>
                <input type="password" name="current_password" class="w-full border px-3 py-2 rounded">
                @error('current_password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <!-- Password Baru dengan Toggle SVG -->
            <div class="mb-4">
                <label class="block mb-1">Password Baru</label>
                <div class="relative">
                    <input id="newPassword" type="password" name="password"
                           class="w-full rounded-lg border border-blue-300 px-4 py-2 pr-10 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('password') border-red-500 @enderror">

                    <!-- Toggle Eye Icon -->
                    <span onclick="togglePassword('newPassword', 'eyeIconNew')"
                          class="absolute inset-y-0 right-3 flex items-center cursor-pointer">
                        <svg id="eyeIconNew" xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 
                                     8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7
                                     -4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </span>
                </div>
                @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <!-- Konfirmasi Password Baru -->
            <div class="mb-4">
                <label class="block mb-1">Konfirmasi Password Baru</label>
                <div class="relative">
                    <input id="confirmPassword" type="password" name="password_confirmation"
                           class="w-full rounded-lg border border-blue-300 px-4 py-2 pr-10 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400">

                    <!-- Toggle Eye Icon -->
                    <span onclick="togglePassword('confirmPassword', 'eyeIconConfirm')"
                          class="absolute inset-y-0 right-3 flex items-center cursor-pointer">
                        <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 
                                     8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7
                                     -4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </span>
                </div>
            </div>

            <!-- Tombol Simpan -->
            <div class="flex justify-center">
                <button type="submit"
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 rounded-lg shadow-md transition duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Script: Toggle Password Visibility -->
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === "password") {
                input.type = "text";
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 
                             9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            } else {
                input.type = "password";
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.269-2.944-9.543-7
                           a9.974 9.974 0 012.216-3.592m3.048-2.134A9.956 9.956 0 0112 5
                           c4.478 0 8.269 2.944 9.543 7a9.97 9.97 0 01-4.293 5.178M15 12
                           a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 3l18 18" />
                `;
            }
        }
    </script>
</x-layouts.app>