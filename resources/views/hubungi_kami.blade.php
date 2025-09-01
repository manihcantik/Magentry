<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hubungi Kami</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-blue-50 font-sans text-gray-800 min-h-screen flex items-center justify-center px-4">

  <div class="max-w-xl w-full bg-white p-8 rounded-2xl shadow-lg space-y-6">
    <h2 class="text-2xl font-bold text-blue-600 text-center">Hubungi Kami</h2>

    <p class="text-center text-gray-600 text-sm">
      Jika kamu mengalami kendala atau punya pertanyaan, silakan isi formulir di bawah atau hubungi kami langsung.
    </p>

    {{-- Pesan sukses --}}
    @if(session('success'))
      <div class="bg-green-100 text-green-700 p-3 rounded text-sm text-center">
        {{ session('success') }} <br>
        Kami mohon maaf atas ketidaknyamanan yang terjadi.
      </div>
    @endif

    <form action="{{ route('hubungi.kirim') }}" method="POST" class="space-y-4">
      @csrf

      <div>
        <label for="nama" class="block text-blue-700 font-medium mb-1">Nama</label>
        <input type="text" id="nama" name="nama" required
          class="w-full border border-blue-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-400">
      </div>

      <div>
        <label for="email" class="block text-blue-700 font-medium mb-1">Email</label>
        <input type="email" id="email" name="email" required
          class="w-full border border-blue-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-400">
      </div>

      <div>
        <label for="pesan" class="block text-blue-700 font-medium mb-1">Pesan</label>
        <textarea id="pesan" name="pesan" rows="4" required
          class="w-full border border-blue-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-400"></textarea>
      </div>

      <div>
        <button type="submit"
          class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 font-semibold rounded-lg shadow-md transition duration-200">
          Kirim Pesan
        </button>
      </div>
    </form>

    <p class="text-center text-sm text-gray-500">
  <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
    Kembali ke halaman login
  </a>
</p>

  </div>

 
  </script>

</body>
</html>
