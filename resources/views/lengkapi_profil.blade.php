<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Sekarang</title>
  @vite('resources/css/app.css')
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-blue-50 font-sans leading-relaxed text-gray-800">

  <!-- Notifikasi error -->
  @if ($errors->any())
    <div class="max-w-lg mx-auto mt-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded">
      <ul class="list-disc pl-5 text-sm">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- Form Pendaftaran -->
  <main class="py-10">
    <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-xl px-8 py-10">
      <h2 class="text-center text-2xl font-bold text-blue-500 mb-6">Lengkapi Profil</h2>

      <form action="{{ route('profil.simpan') }}" method="POST">
        @csrf

        <!-- ID -->
        <div>
          <label for="user_id" class="block mb-1 font-medium text-blue-700">ID User</label>
          <input id="user_id" name="user_id" type="text" readonly 
            value="{{ Auth::user()->user_id }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm bg-gray-100 text-gray-700">
        </div>

        <!-- Nama -->
        <div>
          <label for="nama" class="block mb-1 font-medium text-blue-700">Nama Lengkap</label>
          <input id="nama" name="nama" type="text" readonly 
            value="{{ Auth::user()->nama }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm bg-gray-100 text-gray-700">
        </div>

        <!-- Email -->
        <div>
          <label for="email" class="block mb-1 font-medium text-blue-700">Email</label>
          <input id="email" name="email" type="email" required
            class="w-full rounded-lg border border-blue-300 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 px-4 py-2 text-sm shadow-sm">
        </div>

        <!-- No hp -->
        <div>
          <label for="no_hp" class="block mb-1 font-medium text-blue-700">No. Telepon</label>
          <input id="no_hp" name="no_hp" type="text"
            class="w-full rounded-lg border border-blue-300 focus:ring-2 focus:ring-blue-400 px-4 py-2 text-sm shadow-sm">
        </div>

        <!-- Password Lama -->
        <div>
          <label for="password" class="block mb-1 font-medium text-blue-700">Password Lama</label>
          <input id="password" name="password_lama" type="text" readonly 
            value="{{ \Carbon\Carbon::parse(Auth::user()->tanggal_lahir)->format('Y-m-d') }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm bg-gray-100 text-gray-700">
        </div>

        <!-- Password Baru -->
<div x-data="{ showPassword: false }">
    <label for="password_baru" class="block mb-1 font-medium text-blue-700">Password Baru</label>
    
    <div class="relative">
        <input 
            id="password_baru" 
            name="password_baru" 
            :type="showPassword ? 'text' : 'password'" 
            required 
            minlength="8"
            class="w-full rounded-lg border border-blue-300 focus:ring-2 focus:ring-blue-400 px-4 py-2 text-sm shadow-sm pr-10"
            placeholder="Minimal 8 karakter"
        >

        <!-- Toggle Eye Icon (SVG) -->
        <span 
            @click="showPassword = !showPassword" 
            class="absolute inset-y-0 right-3 flex items-center cursor-pointer text-gray-500">
            <svg xmlns="http://www.w3.org/2000/svg" 
                class="h-5 w-5" 
                fill="none" 
                viewBox="0 0 24 24" 
                stroke="currentColor"
            >
                <path 
                    x-show="!showPassword" 
                    stroke-linecap="round" 
                    stroke-linejoin="round" 
                    stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path 
                    x-show="!showPassword" 
                    stroke-linecap="round" 
                    stroke-linejoin="round" 
                    stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" 
                    x-show="!showPassword"
                />
                <path 
                    x-show="showPassword" 
                    stroke-linecap="round" 
                    stroke-linejoin="round" 
                    stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.269-2.944-9.543-7a9.974 9.974 0 012.216-3.592m3.048-2.134A9.956 9.956 0 0112 5c4.478 0 8.269 2.944 9.543 7a9.97 9.97 0 01-4.293 5.178M15 12a3 3 0 11-6 0 3 3 0 016 0z" 
                    style="display: none"
                />
                <path 
                    x-show="showPassword" 
                    stroke-linecap="round" 
                    stroke-linejoin="round" 
                    stroke-width="2"
                    d="M3 3l18 18" 
                    style="display: none"
                />
            </svg>
        </span>
    </div>

    <!-- Petunjuk Password -->
    <div class="mt-2 text-xs text-gray-600">
        <p>📌 Password harus <strong>minimal 8 karakter</strong>.</p>
        <p x-show="document.getElementById('password_baru').value.length > 0 && document.getElementById('password_baru').value.length < 8" 
           class="text-red-500">
            ❌ Terlalu pendek
        </p>
        <p x-show="document.getElementById('password_baru').value.length >= 8" 
           class="text-green-500">
            ✅ Memenuhi syarat panjang
        </p>
    </div>
</div>

<!-- Konfirmasi Password -->
<div x-data="{ showConfirm: false }">
    <label for="password_confirmation" class="block mb-1 font-medium text-blue-700">Konfirmasi Password Baru</label>
    <div class="relative">
        <input 
            id="password_confirmation" 
            name="password_confirmation" 
            :type="showConfirm ? 'text' : 'password'" 
            required 
            minlength="8"
            class="w-full rounded-lg border border-blue-300 focus:ring-2 focus:ring-blue-400 px-4 py-2 text-sm shadow-sm pr-10"
            placeholder="Ketik ulang password baru"
        >
        <span 
            @click="showConfirm = !showConfirm" 
            class="absolute inset-y-0 right-3 flex items-center cursor-pointer text-gray-500">
            <svg xmlns="http://www.w3.org/2000/svg" 
                class="h-5 w-5" 
                fill="none" 
                viewBox="0 0 24 24" 
                stroke="currentColor"
            >
                <path 
                    x-show="!showConfirm" 
                    stroke-linecap="round" 
                    stroke-linejoin="round" 
                    stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path 
                    x-show="!showConfirm" 
                    stroke-linecap="round" 
                    stroke-linejoin="round" 
                    stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" 
                />
                <path 
                    x-show="showConfirm" 
                    stroke-linecap="round" 
                    stroke-linejoin="round" 
                    stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.269-2.944-9.543-7a9.974 9.974 0 012.216-3.592m3.048-2.134A9.956 9.956 0 0112 5c4.478 0 8.269 2.944 9.543 7a9.97 9.97 0 01-4.293 5.178M15 12a3 3 0 11-6 0 3 3 0 016 0z" 
                    style="display: none"
                />
                <path 
                    x-show="showConfirm" 
                    stroke-linecap="round" 
                    stroke-linejoin="round" 
                    stroke-width="2"
                    d="M3 3l18 18" 
                    style="display: none"
                />
            </svg>
        </span>
    </div>
</div>

        <!-- Tombol Submit -->
        <div class="pt-4">
          <button type="submit"
            class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-lg font-semibold transition duration-200 shadow-md">
            Konfirmasi
          </button>
        </div>
      </form>
    </div>
  </main>
</body>
</html>