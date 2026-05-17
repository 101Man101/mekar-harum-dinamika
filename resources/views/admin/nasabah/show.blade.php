<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-2">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ __('Review & Eksekusi Berkas') }}
            </h2>
            
            <div class="flex items-center gap-3">
                <!-- Tombol Edit Khusus Admin -->
                <a href="{{ route('nasabah.edit', $nasabah->id) }}" class="px-4 py-2 bg-amber-500 border border-amber-600 rounded-lg font-bold text-xs text-white uppercase hover:bg-amber-600 transition-all shadow-sm flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit Data
                </a>
                
                <a href="{{ route('admin.nasabah.index') }}" class="px-4 py-2 bg-white border border-slate-300 rounded-lg font-bold text-xs text-slate-700 uppercase hover:bg-slate-50 hover:text-indigo-600 transition-all shadow-sm">
                    &larr; Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- HEADER PROFIL NASABAH -->
            <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-50 rounded-full opacity-50 pointer-events-none"></div>
                
                <div class="z-10">
                    <h3 class="text-3xl font-black text-slate-900 tracking-tight">{{ $nasabah->nama_lengkap }}</h3>
                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded text-xs font-bold font-mono">NIP: {{ $nasabah->nip }}</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="bg-amber-50 text-amber-700 px-2.5 py-1 rounded text-xs font-bold flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            {{ $nasabah->nomor_hp ?? '-' }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-4 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Diinput oleh: <strong class="text-slate-700">{{ $nasabah->marketing->name }}</strong>
                    </p>
                </div>

                <div class="w-full md:w-auto text-left md:text-right bg-gradient-to-br from-emerald-50 to-emerald-100/50 p-5 rounded-xl border border-emerald-200 min-w-[240px] z-10 shadow-inner">
                    <p class="text-emerald-600 text-[10px] font-black uppercase tracking-widest mb-1.5 flex items-center md:justify-end gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Nominal Diajukan
                    </p>
                    <p class="text-3xl font-black text-emerald-700 tracking-tight">Rp {{ number_format($nasabah->nominal_pinjaman, 0, ',', '.') }}</p>
                    @if($nasabah->bank)
                        <p class="text-xs font-bold text-emerald-600 mt-2 bg-white/60 inline-block px-2 py-0.5 rounded">Tujuan: {{ $nasabah->bank->nama_bank }}</p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- KOLOM KIRI (KONTEN UTAMA) -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- BOX WILAYAH -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                        <div class="flex items-center gap-2 mb-4 border-b border-slate-100 pb-3">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <h4 class="text-lg font-bold text-slate-800">Domisili Wilayah</h4>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div>
                                <p class="text-[10px] uppercase font-bold tracking-widest text-slate-400 mb-1">Provinsi</p>
                                <p class="text-sm font-semibold text-slate-800">{{ $nasabah->provinsi ?? 'Belum Diinput' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase font-bold tracking-widest text-slate-400 mb-1">Kota / Kabupaten</p>
                                <p class="text-sm font-semibold text-slate-800">{{ $nasabah->kota_kabupaten ?? 'Belum Diinput' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase font-bold tracking-widest text-slate-400 mb-1">Kecamatan</p>
                                <p class="text-sm font-semibold text-slate-800">{{ $nasabah->kecamatan_kelurahan ?? 'Belum Diinput' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- BOX DOKUMEN -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                        <div class="flex items-center gap-2 mb-4 border-b border-slate-100 pb-3">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <h4 class="text-lg font-bold text-slate-800">Pemeriksaan Dokumen Syarat</h4>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if($nasabah->file_ktp)
                            <a href="{{ asset('storage/' . $nasabah->file_ktp) }}" target="_blank" class="block p-5 bg-white border border-slate-200 rounded-xl hover:border-indigo-400 hover:shadow-lg hover:-translate-y-1 transition-all text-center group">
                                <div class="text-4xl mb-3 group-hover:scale-110 transition-transform">🪪</div>
                                <div class="font-bold text-slate-800 text-sm">KTP Nasabah</div>
                                <div class="mt-2 inline-block px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-bold uppercase tracking-widest group-hover:bg-indigo-600 group-hover:text-white transition-colors">Buka Dokumen</div>
                            </a>
                            @endif

                            @if($nasabah->foto_nasabah)
                            <a href="{{ asset('storage/' . $nasabah->foto_nasabah) }}" target="_blank" class="block p-5 bg-white border border-slate-200 rounded-xl hover:border-indigo-400 hover:shadow-lg hover:-translate-y-1 transition-all text-center group">
                                <div class="text-4xl mb-3 group-hover:scale-110 transition-transform">🖼️</div>
                                <div class="font-bold text-slate-800 text-sm">Foto Nasabah</div>
                                <div class="mt-2 inline-block px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-bold uppercase tracking-widest group-hover:bg-indigo-600 group-hover:text-white transition-colors">Buka Dokumen</div>
                            </a>
                            @endif
                        </div>
                    </div>

                    <!-- BOX RIWAYAT -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                        <div class="flex items-center gap-2 mb-6 border-b border-slate-100 pb-3">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <h3 class="text-lg font-bold text-slate-800">Riwayat Audit & Tracking</h3>
                        </div>
                        
                        <div class="border-l-2 border-slate-200 ml-3 space-y-6">
                            <div class="relative pl-6">
                                <div class="absolute -left-[9px] top-1 w-4 h-4 bg-slate-200 border-2 border-white rounded-full"></div>
                                <p class="text-xs font-bold text-slate-400">{{ $nasabah->created_at->format('d M Y, H:i') }}</p>
                                <p class="text-sm font-bold text-slate-700 mt-0.5">Berkas Masuk (Pending)</p>
                            </div>
                            @foreach($nasabah->logs as $log)
                            <div class="relative pl-6">
                                <div class="absolute -left-[9px] top-1 w-4 h-4 bg-indigo-500 border-2 border-white rounded-full ring-2 ring-indigo-100"></div>
                                <p class="text-xs font-bold text-indigo-400">{{ $log->created_at->format('d M Y, H:i') }}</p>
                                <p class="text-sm mt-0.5 text-slate-700">Status diubah menjadi <strong class="text-indigo-600 uppercase">{{ $log->status_baru }}</strong></p>
                                <p class="text-[10px] uppercase font-bold tracking-widest text-slate-400 mt-1">Oleh: {{ $log->user->name ?? 'Admin' }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN (PANEL EKSEKUSI ADMIN) -->
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 sticky top-6">
                        <h4 class="text-lg font-black text-slate-900 border-b border-slate-100 pb-3 mb-4 flex items-center">
                            <span class="mr-2 text-xl">⚡</span> Panel Eksekusi
                        </h4>
                        
                        <p class="text-xs text-slate-500 mb-5 leading-relaxed bg-slate-50 p-3 rounded-lg border border-slate-100">
                            Pilih status terbaru untuk nasabah ini. Sistem otomatis mencatat riwayat perubahan dan memperbarui statistik di Dashboard.
                        </p>

                        <form action="{{ route('admin.nasabah.update-status', $nasabah->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="space-y-3 mb-6">
                                <label class="flex items-center p-3.5 border rounded-xl cursor-pointer transition-all {{ $nasabah->status_pengajuan == 'pending' ? 'bg-amber-50 border-amber-400 shadow-sm ring-1 ring-amber-400' : 'border-slate-200 hover:bg-slate-50 hover:border-slate-300' }}">
                                    <input type="radio" name="status_pengajuan" value="pending" class="w-4 h-4 text-amber-500 focus:ring-amber-500 border-slate-300" {{ $nasabah->status_pengajuan == 'pending' ? 'checked' : '' }}>
                                    <div class="ml-3">
                                        <span class="block font-bold text-sm text-slate-800">Pending</span>
                                        <span class="block text-[10px] text-slate-500 mt-0.5">Berkas perlu ditinjau ulang.</span>
                                    </div>
                                </label>
                                
                                <label class="flex items-center p-3.5 border rounded-xl cursor-pointer transition-all {{ $nasabah->status_pengajuan == 'diproses_bank' ? 'bg-blue-50 border-blue-400 shadow-sm ring-1 ring-blue-400' : 'border-slate-200 hover:bg-slate-50 hover:border-slate-300' }}">
                                    <input type="radio" name="status_pengajuan" value="diproses_bank" class="w-4 h-4 text-blue-600 focus:ring-blue-600 border-slate-300" {{ $nasabah->status_pengajuan == 'diproses_bank' ? 'checked' : '' }}>
                                    <div class="ml-3">
                                        <span class="block font-bold text-sm text-slate-800">Diproses Bank</span>
                                        <span class="block text-[10px] text-slate-500 mt-0.5">Berkas dinilai pihak bank.</span>
                                    </div>
                                </label>
                                
                                <label class="flex items-center p-3.5 border rounded-xl cursor-pointer transition-all {{ $nasabah->status_pengajuan == 'disetujui' ? 'bg-emerald-50 border-emerald-400 shadow-sm ring-1 ring-emerald-400' : 'border-slate-200 hover:bg-slate-50 hover:border-slate-300' }}">
                                    <input type="radio" name="status_pengajuan" value="disetujui" class="w-4 h-4 text-emerald-600 focus:ring-emerald-600 border-slate-300" {{ $nasabah->status_pengajuan == 'disetujui' ? 'checked' : '' }}>
                                    <div class="ml-3">
                                        <span class="block font-bold text-sm text-slate-800">Disetujui</span>
                                        <span class="block text-[10px] text-slate-500 mt-0.5">Pinjaman dicairkan ke nasabah.</span>
                                    </div>
                                </label>
                                
                                <label class="flex items-center p-3.5 border rounded-xl cursor-pointer transition-all {{ $nasabah->status_pengajuan == 'ditolak' ? 'bg-rose-50 border-rose-400 shadow-sm ring-1 ring-rose-400' : 'border-slate-200 hover:bg-slate-50 hover:border-slate-300' }}">
                                    <input type="radio" name="status_pengajuan" value="ditolak" class="w-4 h-4 text-rose-600 focus:ring-rose-600 border-slate-300" {{ $nasabah->status_pengajuan == 'ditolak' ? 'checked' : '' }}>
                                    <div class="ml-3">
                                        <span class="block font-bold text-sm text-slate-800">Ditolak</span>
                                        <span class="block text-[10px] text-slate-500 mt-0.5">Syarat tidak terpenuhi.</span>
                                    </div>
                                </label>
                            </div>

                            <button type="submit" onclick="return confirm('Yakin ingin menyimpan perubahan status ini?')" class="w-full bg-slate-900 text-white font-black tracking-widest uppercase text-sm py-3.5 rounded-xl shadow-md hover:bg-indigo-600 hover:shadow-lg transition-all flex justify-center items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Update Status
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>