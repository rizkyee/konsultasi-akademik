<aside
    id="sidebar"
    class="fixed md:static top-0 left-0 w-64 h-full md:min-h-screen bg-gradient-to-br from-[#4B1D95] to-[#5B3FC1] text-white z-50 transform md:translate-x-0 -translate-x-full transition-transform duration-300 shadow-2xl ring-1 ring-purple-200 md:shadow-none flex flex-col"
>
    <div class="flex items-center justify-between px-6 py-4 border-b border-white/20">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logoapp.png') }}" alt="Logo"
                 class="w-10 h-10 rounded-full shadow ring-2 ring-white/70"/>
            <div class="flex flex-col leading-tight">
                <span class="font-bold text-base tracking-wide">Konsultasi</span>
                <span class="text-sm text-white/80 font-medium">Akademik</span>
                <span class="text-xs text-white bg-green-500 bg-opacity-80 px-2 py-0.5 rounded-full mt-1 w-fit">
                        {{ ucfirst(auth()->user()->role) }}
                </span>
            </div>
        </div>
        <button id="closeSidebar"
                class="md:hidden text-white hover:text-red-400 transition-colors duration-200 p-2 rounded-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-3 overflow-y-auto">

        <a href="{{ route('dosen.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-white/10 text-white font-medium transition-all duration-200 ease-in-out transform hover:scale-105
           {{ request()->routeIs('dosen.dashboard') ? 'bg-white/20 font-bold text-white shadow' : 'hover:bg-white/10 text-white font-medium' }}">
            <svg class="w-5 h-5 mr-3  {{ request()->routeIs('dosen.dashboard') ? 'text-white' : 'text-white/80' }}"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 10l9-7 9 7v11a1 1 0 01-1 1h-5v-5H9v5H4a1 1 0 01-1-1z"/>
            </svg>
            Dashboard
        </a>

        <a href="{{ route('dosen.konsultasi-masuk') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-white/10 text-white font-medium transition-all duration-200 ease-in-out transform hover:scale-105
          {{ request()->routeIs('dosen.konsultasi-masuk') ? 'bg-white/20 font-bold text-white shadow' : 'hover:bg-white/10 text-white font-medium' }}">
            <svg
                class="w-5 h-5 mr-3  {{ request()->routeIs('dosen.konsultasi-masuk') ? 'text-white' : 'text-white/80' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 6V4m0 2a9 9 0 00-9 9v5h18v-5a9 9 0 00-9-9zm0 0v2m0-2a9 9 0 019 9v5h-9"/>
            </svg>
            Konsultasi Masuk
            @if($jumlahKonsultasiBaru > 0)
                <span class="ml-2 inline-block bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
        {{ $jumlahKonsultasiBaru }}
    </span>
            @endif

        </a>

        <a href="{{ route('dosen.konsultasi-detail') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-white/10 text-white font-medium transition-all duration-200 ease-in-out transform hover:scale-105
         {{ request()->routeIs('dosen.konsultasi-detail') ? 'bg-white/20 font-bold text-white shadow' : 'hover:bg-white/10 text-white font-medium' }}">
            <svg
                class="w-5 h-5 mr-3 {{ request()->routeIs('dosen.konsultasi-detail') ? 'text-white' : 'text-white/80' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M7 8h10M7 12h4m-4 4h10M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
            </svg>
            Detail Konsultasi
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center px-4 py-3 rounded-xl bg-orange-500 text-white font-bold shadow hover:bg-orange-600 transition-all duration-200 transform hover:scale-105">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                </svg>
                Logout
            </button>
        </form>
    </nav>
</aside>
