<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-2">
            <span class="text-amber-500">🏦</span> {{ __('Verifikasi Pencairan Insentif') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- NOTIFIKASI -->
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-xl flex items-center gap-3 shadow-sm">
                    <span class="text-xl">✅</span>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4 bg-slate-50/50">
                    <h3 class="text-lg font-black text-slate-800">Daftar Tagihan Marketing</h3>

                    <!-- FILTER STATUS -->
                    <form method="GET" action="{{ route('admin.insentif.index') }}" class="flex items-center gap-2">
                        <select name="status" onchange="this.form.submit()" class="text-sm rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-semibold text-slate-600">
                            <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Verifikasi (Pending)</option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Sudah Cair (Disetujui)</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-widest border-b border-slate-200">
                                <th class="p-4 font-bold">Marketing</th>
                                <th class="p-4 font-bold">Periode</th>
                                <th class="p-4 font-bold">Pencapaian (Cair)</th>
                                <th class="p-4 font-bold">Tagihan Insentif</th>
                                <th class="p-4 font-bold">Aksi Eksekusi & Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                            @forelse($insentifs as $insentif)
                                <tr class="hover:bg-slate-50 transition-colors {{ $insentif->status == 'pending' ? 'bg-amber-50/20' : '' }}">
                                    <td class="p-4">
                                        <div class="font-black text-slate-800">{{ $insentif->marketing->name }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">Tgl Masuk: {{ $insentif->created_at->format('d M Y') }}</div>
                                    </td>
                                    <td class="p-4 font-black text-indigo-900">{{ $insentif->periode_bulan }}</td>
                                    <td class="p-4 font-medium text-slate-600">Rp {{ number_format($insentif->total_pencairan, 0, ',', '.') }}</td>
                                    <td class="p-4 font-black text-emerald-600">Rp {{ number_format($insentif->nominal_insentif, 0, ',', '.') }}</td>
                                    <td class="p-4">
                                        <!-- FORM EKSEKUSI INLINE (PRAKTIS UNTUK ADMIN) -->
                                        <form action="{{ route('admin.insentif.update', $insentif->id) }}" method="POST" class="flex flex-col sm:flex-row gap-2">
                                            @csrf
                                            @method('PUT')
                                            
                                            <select name="status" class="text-xs rounded-lg border-slate-300 font-bold focus:ring-indigo-500 shadow-sm {{ $insentif->status == 'pending' ? 'bg-amber-50 text-amber-700' : ($insentif->status == 'disetujui' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700') }}">
                                                <option value="pending" {{ $insentif->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                                <option value="disetujui" {{ $insentif->status == 'disetujui' ? 'selected' : '' }}>✅ Cairkan (Setujui)</option>
                                                <option value="ditolak" {{ $insentif->status == 'ditolak' ? 'selected' : '' }}>❌ Tolak</option>
                                            </select>

                                            <input type="text" name="catatan_admin" value="{{ $insentif->catatan_admin }}" placeholder="Catatan (Opsional)..." class="text-xs rounded-lg border-slate-300 shadow-sm focus:ring-indigo-500 w-full sm:w-40 placeholder-slate-400">

                                            <button type="submit" onclick="return confirm('Simpan perubahan insentif ini?')" class="bg-indigo-600 text-white px-3 py-2 rounded-lg text-xs font-bold hover:bg-indigo-700 shadow-sm transition-colors whitespace-nowrap">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-12 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 text-slate-400 mb-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-medium">Belum ada tagihan insentif yang masuk.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($insentifs->hasPages())
                    <div class="p-4 border-t border-slate-100 bg-slate-50">
                        {{ $insentifs->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>