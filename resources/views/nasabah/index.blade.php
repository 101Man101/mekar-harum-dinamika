<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                {{ __('Data Pengajuan Nasabah') }}
            </h2>
            <a href="{{ route('nasabah.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Input Pengajuan Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Alert Success -->
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="text-emerald-500 bg-white rounded-full p-1 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </span>
                        <p class="font-semibold text-sm">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="text-emerald-600 hover:text-emerald-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">👥</div>
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Total Pengajuan</p>
                        <p class="text-2xl font-black text-slate-800">{{ $totalNasabah }}</p>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">✅</div>
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Disetujui (Cair)</p>
                        <p class="text-2xl font-black text-slate-800">{{ $totalDisetujui }}</p>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">⏳</div>
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Menunggu Proses</p>
                        <p class="text-2xl font-black text-slate-800">{{ $totalPending }}</p>
                    </div>
                </div>
            </div>

            <!-- Tabel Data -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100">
                
                <!-- Filter Bar -->
                <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                    <form method="GET" action="{{ route('nasabah.index') }}" class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1 relative">
                            <svg class="absolute left-3 top-3 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari NIK atau Nama Lengkap..." class="w-full pl-10 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm text-sm">
                        </div>
                        <select name="status" class="rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm text-sm min-w-[150px]">
                            <option value="semua">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="diproses_bank" {{ request('status') == 'diproses_bank' ? 'selected' : '' }}>Diproses Bank</option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
                            Filter Data
                        </button>
                        @if(request()->has('search') || request()->has('status'))
                            <a href="{{ route('nasabah.index') }}" class="px-4 py-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-lg shadow-sm transition-colors text-center">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Table Container -->
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[11px]">
                            <tr>
                                <th scope="col" class="px-6 py-4">Data Nasabah</th>
                                <th scope="col" class="px-6 py-4">Kontak & Wilayah</th>
                                <th scope="col" class="px-6 py-4">Pengajuan</th>
                                <th scope="col" class="px-6 py-4 text-center">Status</th>
                                <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($nasabahs as $nasabah)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    
                                    <!-- Kolom 1: Profil -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            @if($nasabah->foto_nasabah)
                                                <img src="{{ asset('storage/' . $nasabah->foto_nasabah) }}" alt="Foto" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                                            @else
                                                <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                                                    {{ substr($nasabah->nama_lengkap, 0, 1) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-bold text-slate-800">{{ $nasabah->nama_lengkap }}</div>
                                                <div class="text-xs text-slate-500">NIK: {{ $nasabah->nip }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Kolom 2: Info Kontak -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-slate-800 font-medium">📞 {{ $nasabah->nomor_hp }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5">📍 {{ $nasabah->kota_kabupaten }}, {{ $nasabah->provinsi }}</div>
                                    </td>

                                    <!-- Kolom 3: Finansial -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-bold text-emerald-600">Rp {{ number_format($nasabah->nominal_pinjaman, 0, ',', '.') }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5">Bank: {{ $nasabah->bank ? $nasabah->bank->nama_bank : '-' }}</div>
                                    </td>

                                    <!-- Kolom 4: Status -->
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($nasabah->status_pengajuan == 'disetujui')
                                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">Disetujui</span>
                                        @elseif($nasabah->status_pengajuan == 'ditolak')
                                            <span class="px-3 py-1 bg-rose-100 text-rose-700 text-xs font-bold rounded-full">Ditolak</span>
                                        @elseif($nasabah->status_pengajuan == 'diproses_bank')
                                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">Diproses</span>
                                        @else
                                            <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full">Pending</span>
                                        @endif
                                    </td>

                                    <!-- Kolom 5: Aksi -->
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <!-- Tombol Detail -->
                                            <a href="{{ route('nasabah.show', $nasabah->id) }}" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Lihat Detail">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            
                                            <!-- Tombol Edit -->
                                            <a href="{{ route('nasabah.edit', $nasabah->id) }}" class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-colors" title="Edit Data">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>

                                            <!-- Tombol Hapus -->
                                            <form action="{{ route('nasabah.destroy', $nasabah->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data nasabah ini beserta dokumennya secara permanen?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Data">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-slate-400">
                                            <svg class="w-16 h-16 mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path></svg>
                                            <p class="text-lg font-semibold text-slate-600">Belum ada data pengajuan</p>
                                            <p class="text-sm mt-1">Silakan klik "Input Pengajuan Baru" untuk memulai.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <!-- Custom Pagination -->
                @if($nasabahs->hasPages())
                    <div class="p-6 border-t border-slate-100 bg-white flex flex-col sm:flex-row items-center justify-between gap-4 rounded-b-2xl">
                        
                        <!-- Info Text -->
                        <div class="text-sm text-slate-500">
                            Menampilkan <span class="font-bold text-slate-800">{{ $nasabahs->firstItem() }}</span> sampai <span class="font-bold text-slate-800">{{ $nasabahs->lastItem() }}</span> dari <span class="font-bold text-slate-800">{{ $nasabahs->total() }}</span> pengajuan
                        </div>
                        
                        <!-- Page Numbers -->
                        <div class="flex items-center gap-1">
                            
                            <!-- Tombol Previous -->
                            @if ($nasabahs->onFirstPage())
                                <span class="px-3 py-2 rounded-lg border border-slate-200 text-slate-400 bg-slate-50 cursor-not-allowed">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                </span>
                            @else
                                <a href="{{ $nasabahs->previousPageUrl() }}" class="px-3 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                </a>
                            @endif

                            <!-- Angka Halaman -->
                            @foreach ($nasabahs->links()->elements as $element)
                                <!-- Separator Tiga Titik (...) -->
                                @if (is_string($element))
                                    <span class="px-3 py-2 text-slate-400 font-medium">{{ $element }}</span>
                                @endif

                                <!-- Array Nomor Halaman -->
                                @if (is_array($element))
                                    @foreach ($element as $page => $url)
                                        @if ($page == $nasabahs->currentPage())
                                            <span class="px-3.5 py-2 rounded-lg bg-indigo-600 text-white font-bold shadow-sm text-sm">{{ $page }}</span>
                                        @else
                                            <a href="{{ $url }}" class="px-3.5 py-2 rounded-lg border border-slate-200 text-slate-600 text-sm font-medium hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-colors">{{ $page }}</a>
                                        @endif
                                    @endforeach
                                @endif
                            @endforeach

                            <!-- Tombol Next -->
                            @if ($nasabahs->hasMorePages())
                                <a href="{{ $nasabahs->nextPageUrl() }}" class="px-3 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            @else
                                <span class="px-3 py-2 rounded-lg border border-slate-200 text-slate-400 bg-slate-50 cursor-not-allowed">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </span>
                            @endif
                            
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>