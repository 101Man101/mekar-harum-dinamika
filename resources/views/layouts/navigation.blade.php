<div
    class="md:hidden flex items-center justify-between bg-slate-900/95 backdrop-blur-md text-white h-16 px-5 shrink-0 shadow-sm border-b border-slate-800 sticky top-0 z-30">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
        <img src="{{ asset('img/logo.png') }}" alt="Logo PT MHD" class="h-9 w-auto object-contain">
        <span class="font-black tracking-widest text-lg text-white">MEKAR</span>
    </a>

    <button @click="sidebarOpen = !sidebarOpen"
        class="text-slate-300 hover:text-white focus:outline-none p-1.5 -mr-1.5 rounded-lg hover:bg-slate-800 transition-colors active:scale-95">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"></path>
            <path x-show="sidebarOpen" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
</div>

<div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm md:hidden"
    @click="sidebarOpen = false">
</div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 w-[280px] md:w-64 bg-slate-900 text-slate-300 transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-0 flex flex-col shadow-2xl md:shadow-xl shrink-0 border-r border-slate-800/50">

    <div class="hidden md:flex items-center justify-center h-20 border-b border-slate-800 bg-slate-950/30">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
            <img src="{{ asset('img/logo.png') }}" alt="Logo Mekar"
                class="w-auto h-12 object-contain group-hover:scale-105 transition-transform duration-300">
            <div class="flex flex-col">
                <span class="font-black text-white text-xl leading-none tracking-widest uppercase">MEKAR</span>
                <span class="text-[9px] font-bold text-indigo-400 uppercase tracking-widest mt-1">Harum Dinamika</span>
            </div>
        </a>
    </div>

    <div class="p-5 md:p-6 border-b border-slate-800 bg-slate-900/50">
        <div class="flex items-center gap-3">
            <div
                class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg shadow-inner">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</div>
                <div
                    class="inline-block px-2 py-0.5 mt-1 rounded bg-indigo-500/20 border border-indigo-500/30 text-[9px] font-black tracking-widest text-indigo-300 uppercase">
                    {{ Auth::user()->roles->first()->name }}
                </div>
            </div>
        </div>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">

        <a href="{{ route('dashboard') }}"
            class="flex items-center px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-slate-800/80 hover:text-white text-slate-400' }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-indigo-200' : 'text-slate-500' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                </path>
            </svg>
            Dashboard
        </a>

        @role('admin')
            <div class="pt-6 pb-2">
                <p class="px-4 md:px-3 text-[10px] font-black tracking-widest text-slate-500 uppercase">Operasional &
                    Layanan</p>
            </div>

            <a href="{{ route('nasabah.create') }}"
                class="flex items-center px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 {{ request()->routeIs('nasabah.create') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-slate-800/80 hover:text-white text-slate-400' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('nasabah.create') ? 'text-indigo-200' : 'text-slate-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Input Pengajuan Baru
            </a>

            <a href="{{ route('admin.nasabah.index') }}"
                class="flex items-center px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.nasabah.*') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-slate-800/80 hover:text-white text-slate-400' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.nasabah.*') ? 'text-indigo-200' : 'text-slate-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Verifikasi Dokumen
            </a>

            <a href="{{ route('admin.insentif.index') }}"
                class="flex items-center px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.insentif.*') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-slate-800/80 hover:text-white text-slate-400' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.insentif.*') ? 'text-indigo-200' : 'text-slate-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
                Verifikasi Insentif
            </a>

            <div class="pt-4 pb-2 mt-2">
                <p class="px-4 md:px-3 text-[10px] font-black tracking-widest text-slate-500 uppercase">Laporan & Aktivitas
                </p>
            </div>

            <a href="{{ route('admin.laporan.index') }}"
                class="flex items-center px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.laporan.*') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-slate-800/80 hover:text-white text-slate-400' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.laporan.*') ? 'text-indigo-200' : 'text-slate-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Laporan Pengajuan
            </a>

            <a href="{{ route('admin.log.index') }}"
                class="flex items-center px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.log.*') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-slate-800/80 hover:text-white text-slate-400' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.log.*') ? 'text-indigo-200' : 'text-slate-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Log Aktivitas Sistem
            </a>

            <div class="pt-4 pb-2 mt-2">
                <p class="px-4 md:px-3 text-[10px] font-black tracking-widest text-slate-500 uppercase">Master & Pengaturan
                </p>
            </div>

            <div x-data="{ open: {{ request()->routeIs('admin.instansi.*') || request()->routeIs('admin.bank.*') || request()->routeIs('admin.provinsi.*') || request()->routeIs('admin.kota.*') || request()->routeIs('admin.kecamatan.*') ? 'true' : 'false' }} }">
                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 hover:bg-slate-800/80 hover:text-white text-slate-400 focus:outline-none">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-slate-500" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4">
                            </path>
                        </svg>
                        <span>Data Master</span>
                    </div>
                    <svg :class="open ? 'rotate-180 text-white' : 'text-slate-500'"
                        class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform -translate-y-2"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    class="mt-1 mb-2 ml-7 space-y-1 border-l border-slate-700/50 pl-3">
                    <a href="{{ route('admin.bank.index') }}"
                        class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.bank.*') ? 'text-indigo-400 bg-slate-800/50' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                        Master Bank
                    </a>
                    <a href="{{ route('admin.provinsi.index') }}"
                        class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.provinsi.*') ? 'text-indigo-400 bg-slate-800/50' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                        Master Provinsi
                    </a>
                    <a href="{{ route('admin.kota.index') }}"
                        class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.kota.*') ? 'text-indigo-400 bg-slate-800/50' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                        Master Kota
                    </a>
                    <a href="{{ route('admin.kecamatan.index') }}"
                        class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.kecamatan.*') ? 'text-indigo-400 bg-slate-800/50' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                        Master Kecamatan
                    </a>
                </div>
            </div>

            <a href="{{ route('admin.users.index') }}"
                class="flex items-center px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-slate-800/80 hover:text-white text-slate-400' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.users.*') ? 'text-indigo-200' : 'text-slate-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                    </path>
                </svg>
                Manajemen User
            </a>
        @endrole

        @role('marketing')
            <div class="pt-6 pb-2">
                <p class="px-4 md:px-3 text-[10px] font-black tracking-widest text-slate-500 uppercase">Data & Pengajuan
                </p>
            </div>

            <a href="{{ route('nasabah.create') }}"
                class="flex items-center px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 {{ request()->routeIs('nasabah.create') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-slate-800/80 hover:text-white text-slate-400' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('nasabah.create') ? 'text-indigo-200' : 'text-slate-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Input Pengajuan Baru
            </a>

            <a href="{{ route('nasabah.index') }}"
                class="flex items-center px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 {{ request()->routeIs('nasabah.index') || request()->routeIs('nasabah.show') || request()->routeIs('nasabah.edit') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-slate-800/80 hover:text-white text-slate-400' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('nasabah.index') || request()->routeIs('nasabah.show') || request()->routeIs('nasabah.edit') ? 'text-indigo-200' : 'text-slate-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
                Data Nasabah
            </a>

            <div class="pt-4 pb-2 mt-2">
                <p class="px-4 md:px-3 text-[10px] font-black tracking-widest text-slate-500 uppercase">Tools & Insentif
                </p>
            </div>

            <a href="{{ route('simulasi') }}"
                class="flex items-center px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 {{ request()->routeIs('simulasi') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-slate-800/80 hover:text-white text-slate-400' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('simulasi') ? 'text-indigo-200' : 'text-slate-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                    </path>
                </svg>
                Simulasi Pinjaman
            </a>

            <a href="{{ route('insentif.index') }}"
                class="flex items-center px-4 md:px-3 py-3 md:py-2.5 rounded-xl text-[15px] md:text-sm font-semibold transition-all duration-200 {{ request()->routeIs('insentif.*') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-slate-800/80 hover:text-white text-slate-400' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('insentif.*') ? 'text-indigo-200' : 'text-slate-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
                Pengajuan Insentif
            </a>
        @endrole

    </nav>

    <div class="p-4 border-t border-slate-800 space-y-2 bg-slate-900/80 mt-auto">
        <a href="{{ route('profile.edit') }}"
            class="flex items-center justify-center w-full px-4 py-2.5 text-sm font-semibold rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-colors">
            Pengaturan Akun
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-bold rounded-xl text-rose-400 bg-rose-500/10 border border-rose-500/20 hover:bg-rose-500 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                    </path>
                </svg>
                Keluar Aplikasi
            </button>
        </form>
    </div>
</aside>
