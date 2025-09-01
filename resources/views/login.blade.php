<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  @vite('resources/css/app.css')
  <title>Login</title>
</head>
<body class="bg-blue-50 font-sans text-gray-800">

  @if (session('success'))
    <div class="max-w-md mx-auto mt-4 bg-green-100 text-green-800 text-sm px-4 py-2 rounded shadow">
      {{ session('success') }}
    </div>
  @endif

  @if (session('error'))
    <div class="max-w-md mx-auto mt-4 bg-red-100 text-red-800 text-sm px-4 py-2 rounded shadow">
      {{ session('error') }}
    </div>
  @endif

  <!-- Akses Diblokir: Arahkan ke Kontak -->
  @if ($errors->has('too_many_attempts'))
    @php
        $seconds = session('lockout_time', 60);
        $minutes = ceil($seconds / 60);
    @endphp
    <div class="max-w-md mx-auto mt-4 bg-orange-100 border-l-4 border-orange-500 text-orange-800 px-4 py-3 rounded shadow text-sm animate-pulse">
      <strong>Akses Diblokir!</strong> Terlalu banyak percobaan login.
      <br>
      <span class="font-medium">Silakan coba lagi dalam <strong id="countdown">{{ $seconds }}</strong> detik</span>
      (±{{ $minutes }} menit).

      <div class="mt-2 text-xs text-orange-700">
        Jika Anda lupa password atau butuh bantuan, silakan 
        <a href="/hubungi_kami" class="font-semibold underline hover:text-orange-900">
          hubungi kami di sini
        </a>.
      </div>
    </div>
  @endif

  <!-- Sisa Percobaan Saat Gagal (Belum Diblokir) -->
  @if ($errors->has('login') && !session('lockout_time'))
    <div class="max-w-md mx-auto mt-4 bg-red-100 text-red-800 text-sm px-4 py-2 rounded shadow">
      Email/ID atau password salah. Sisa percobaan: <strong>{{ session('login_attempts_left', 3) }}</strong>
    </div>
  @endif

  <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md space-y-8 bg-white p-8 rounded-2xl shadow-xl">
      <div class="text-center">
        <h2 class="text-3xl font-extrabold text-blue-600">Selamat Datang</h2>
        <p class="mt-2 text-blue-400 text-sm">Kami senang melihatmu lagi. Yuk login dan lanjutkan aktivitasmu!</p>
      </div>

      <!-- Form Login -->
      <form class="mt-6 space-y-5" action="{{ route('login.process') }}" method="POST" id="login-form">
        @csrf

        <!-- Username -->
        <div>
          <label for="login" class="block mb-1 font-medium text-blue-700">Email / ID</label>
          <input id="login" name="login" type="text" required
            value="{{ old('login') }}"
            class="w-full rounded-lg border border-blue-300 px-4 py-2 text-sm shadow-sm 
                   focus:outline-none focus:ring-2 focus:ring-blue-400 @error('login') border-red-500 @enderror"
            {{ $errors->has('too_many_attempts') ? 'disabled' : '' }}>
        </div>

        <!-- Password -->
        <div class="mb-4">
          <label for="password" class="block mb-1 font-medium text-blue-700">Password</label>
          
          <div class="relative">
            <input id="password" name="password" type="password" required
              class="w-full rounded-lg border border-blue-300 px-4 py-2 pr-10 text-sm shadow-sm 
                    focus:outline-none focus:ring-2 focus:ring-blue-400 @error('password') border-red-500 @enderror"
              {{ $errors->has('too_many_attempts') ? 'disabled' : '' }}>

            <!-- Toggle Eye Icon -->
            <span onclick="togglePassword()" 
              class="absolute inset-y-0 right-3 flex items-center cursor-pointer">
              <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" 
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

        <!-- Submit Button -->
        <div>
          <button type="submit" id="login-button"
            {{ $errors->has('too_many_attempts') ? 'disabled' : '' }}
            class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 rounded-lg shadow-md transition duration-200
                   {{ $errors->has('too_many_attempts') ? 'opacity-50 cursor-not-allowed' : '' }}">
            Masuk Sekarang
          </button>
        </div>
      </form>

      <!-- Link Kontak di Bawah -->
      <p class="mt-4 text-center text-sm text-gray-600">
        Lupa password atau butuh bantuan?
        <a href="/hubungi_kami" class="font-semibold underline hover:text-orange-900">
            hubungi kami di sini
        </a>
      </p>
    </div>
  </div>

  <!-- Script: Toggle Password & Countdown -->
  <script>
    // Toggle Password Visibility
    function togglePassword() {
      const input = document.getElementById("password");
      const icon = document.getElementById("eyeIcon");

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

    // Countdown Timer
    document.addEventListener('DOMContentLoaded', function () {
      const countdownEl = document.getElementById('countdown');
      if (!countdownEl) return;

      let timeLeft = parseInt(countdownEl.textContent);

      const timer = setInterval(() => {
        timeLeft--;
        countdownEl.textContent = timeLeft;

        if (timeLeft <= 0) {
          clearInterval(timer);
          location.reload(); // Refresh halaman setelah blokir selesai
        }
      }, 1000);
    });
  </script>
</body>
</html>