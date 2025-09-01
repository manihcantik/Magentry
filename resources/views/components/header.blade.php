<header class="bg-white shadow-sm sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
        <!-- Tombol Hamburger + Badge (Hanya untuk Role SDM) -->
        <div class="flex items-center">
            <button id="sidebar-toggle"
                    class="text-gray-700 focus:outline-none mr-3 relative"
                    aria-label="Buka menu"
                    title="Buka menu navigasi">
                <i class="fas fa-bars text-xl"></i>

                <!-- 🔴 Badge Hanya Muncul Jika Role = 'sdm' -->
                @auth
                    @if(auth()->user()->role === 'sdm')
                        @php
                            $jumlahMenunggu = \App\Models\Izin::whereRaw('LOWER(status) IN (?, ?)', ['pending', 'menunggu'])->count();
                        @endphp
                        @if ($jumlahMenunggu > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center transform scale-90 leading-none"
                                  title="{{ $jumlahMenunggu }} pengajuan menunggu persetujuan">
                                {{ $jumlahMenunggu > 9 ? '9+' : $jumlahMenunggu }}
                            </span>
                        @endif
                    @endif
                @endauth
            </button>

            <!-- Logo & Judul Aplikasi -->
            <div class="flex items-center space-x-3">
                <img src="{{ asset('assets/Logo magentry.png') }}" alt="Logo Magentry"
                     class="w-10 h-10 rounded-full object-contain bg-white border border-gray-200">
                <div class="hidden sm:block">
                    <h1 class="text-lg font-bold text-gray-800">Magentry</h1>
                    <p class="text-xs text-gray-500">Sistem Presensi Magang</p>
                </div>
                <div class="sm:hidden">
                    <h1 class="text-sm font-bold text-gray-800">Magentry</h1>
                </div>
            </div>
        </div>

        <!-- Dropdown Profil Pengguna -->
        @auth
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open"
                        class="flex items-center space-x-1 px-2 py-1 bg-blue-500 text-white rounded-full hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-300 transition"
                        aria-haspopup="true"
                        :aria-expanded="open">
                    <div class="w-8 h-8 bg-white text-blue-600 font-bold rounded-full flex items-center justify-center text-sm">
                        {{ strtoupper(substr(auth()->user()->name ?? auth()->user()->nama, 0, 1)) }}
                    </div>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     @click.outside="open = false"
                     class="absolute right-0 mt-2 w-52 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-50 py-1"
                     role="menu">
                    <div class="px-4 py-2 border-b border-gray-100">
                        <p class="font-semibold text-gray-800 truncate text-sm">
                            {{ Str::limit(auth()->user()->name ?? auth()->user()->nama, 25) }}
                        </p>
                        <p class="text-xs text-gray-600">
                            {{ ucfirst(auth()->user()->role ?? 'User') }}
                        </p>
                    </div>
                    <a href="/profil"
                       class="flex items-center px-4 py-2 text-gray-700 hover:bg-pink-50 hover:text-pink-900 text-sm transition"
                       role="menuitem">
                        <span class="mr-2">📝</span>
                        Kelola Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mx-2 my-1">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center px-4 py-2 text-gray-700 hover:bg-pink-50 hover:text-pink-900 text-sm rounded transition"
                                role="menuitem">
                            <span class="mr-2">🚪</span>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </nav>
</header>