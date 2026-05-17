<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-lg shadow-inner border border-indigo-200">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div>
                <h2 class="font-bold text-xl text-slate-800 leading-tight">
                    {{ __('Pengaturan Akun') }}
                </h2>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-widest mt-0.5">Kelola informasi profil dan keamanan Anda</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- KOLOM KIRI: Kartu Identitas & Navigasi Cepat -->
                <div class="md:col-span-1 space-y-6">
                    
                    <!-- Kartu Identitas -->
                    <div class="bg-white p-6 shadow-sm rounded-2xl border border-slate-200 text-center relative overflow-hidden transition-transform hover:-translate-y-1">
                        <!-- Latar Belakang Warna-warni di Atas -->
                        <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800"></div>
                        
                        <div class="relative mt-6">
                            <!-- Foto Profil Bawaan (Inisial) -->
                            <div class="w-24 h-24 mx-auto rounded-full bg-white p-1.5 shadow-md mb-4 relative z-10">
                                <div class="w-full h-full rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-4xl border border-indigo-100">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                            </div>
                            
                            <h3 class="text-xl font-black text-slate-800 tracking-tight">{{ Auth::user()->name }}</h3>
                            <p class="text-sm text-slate-500 font-medium mb-4">{{ Auth::user()->email }}</p>
                            
                            <span class="inline-block px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-indigo-50 text-indigo-600 border border-indigo-200">
                                {{ Auth::user()->roles->first()->name ?? 'Pegawai' }}
                            </span>
                        </div>
                    </div>

                    <!-- Navigasi Pengaturan (Sticky) -->
                    <div class="bg-white p-6 shadow-sm rounded-2xl border border-slate-200 sticky top-24 hidden md:block">
                        <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 ml-2">Pintasan Menu</h4>
                        <div class="space-y-1.5">
                            <a href="#profil" class="block w-full text-left px-4 py-3 rounded-xl bg-indigo-50 text-indigo-700 font-bold text-sm transition-colors border border-indigo-100/50">
                                👤 Informasi Profil
                            </a>
                            <a href="#password" class="block w-full text-left px-4 py-3 rounded-xl hover:bg-slate-50 text-slate-600 font-medium text-sm transition-colors">
                                🔒 Ubah Password
                            </a>
                            <a href="#hapus" class="block w-full text-left px-4 py-3 rounded-xl hover:bg-rose-50 text-rose-600 font-medium text-sm transition-colors">
                                ⚠️ Hapus Akun
                            </a>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: Form Pengaturan -->
                <div class="md:col-span-2 space-y-6">
                    
                    <!-- Form 1: Informasi Profil -->
                    <div id="profil" class="bg-white p-8 shadow-sm rounded-2xl border border-slate-200 scroll-mt-24">
                        <div class="flex items-center gap-4 mb-6 border-b border-slate-100 pb-5">
                            <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl shadow-inner border border-indigo-100/50">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-slate-800 tracking-tight">Informasi Profil</h3>
                                <p class="text-xs text-slate-500 mt-1 font-medium">Perbarui nama lengkap dan alamat email akun Anda.</p>
                            </div>
                        </div>
                        <div class="max-w-xl">
                            <!-- Memanggil form bawaan Laravel Breeze -->
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <!-- Form 2: Ubah Password -->
                    <div id="password" class="bg-white p-8 shadow-sm rounded-2xl border border-slate-200 scroll-mt-24">
                        <div class="flex items-center gap-4 mb-6 border-b border-slate-100 pb-5">
                            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl shadow-inner border border-amber-100/50">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-slate-800 tracking-tight">Perbarui Password</h3>
                                <p class="text-xs text-slate-500 mt-1 font-medium">Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.</p>
                            </div>
                        </div>
                        <div class="max-w-xl">
                            <!-- Memanggil form bawaan Laravel Breeze -->
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <!-- Form 3: Hapus Akun -->
                    <div id="hapus" class="bg-white p-8 shadow-sm rounded-2xl border border-rose-200 scroll-mt-24 relative overflow-hidden">
                        <!-- Efek Latar Belakang Warna Merah Halus -->
                        <div class="absolute top-0 right-0 w-40 h-40 bg-rose-50 rounded-bl-full pointer-events-none"></div>
                        
                        <div class="flex items-center gap-4 mb-6 border-b border-slate-100 pb-5 relative z-10">
                            <div class="p-3 bg-rose-50 text-rose-600 rounded-xl shadow-inner border border-rose-100/50">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-rose-600 tracking-tight">Hapus Akun Permanen</h3>
                                <p class="text-xs text-slate-500 mt-1 font-medium">Sekali akun dihapus, semua data Anda akan hilang tak berbekas.</p>
                            </div>
                        </div>
                        <div class="max-w-xl relative z-10">
                            <!-- Memanggil form bawaan Laravel Breeze -->
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>