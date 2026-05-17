<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Daftar Verifikasi Pengajuan Nasabah') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-md shadow-sm">
                    <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                <div class="p-6">
                    
                    <div class="flex justify-between items-center mb-6 bg-slate-50 p-4 rounded-lg border border-slate-100">
                        <h3 class="text-sm font-bold text-slate-600 uppercase tracking-widest">Filter Data</h3>
                        
                        <form action="{{ route('admin.nasabah.index') }}" method="GET" class="flex gap-3">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama / NIP..." class="text-sm border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm w-56">
                            
                            <select name="status" class="text-sm border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm w-40">
                                <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="diproses_bank" {{ request('status') == 'diproses_bank' ? 'selected' : '' }}>Diproses Bank</option>
                                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>

                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white font-bold text-xs uppercase rounded-lg hover:bg-indigo-700 transition shadow-sm">
                                Filter
                            </button>
                            
                            @if(request('search') || request('status') && request('status') !== 'semua')
                                <a href="{{ route('admin.nasabah.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 font-bold text-xs uppercase rounded-lg hover:bg-slate-300 transition shadow-sm flex items-center">
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>

                    <div class="overflow-x-auto border border-slate-100 rounded-lg">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="text-xs text-slate-700 uppercase bg-slate-50 border-b">
                                <tr>
                                    <th class="px-6 py-4">Nasabah</th>
                                    <th class="px-6 py-4">Instansi</th>
                                    <th class="px-6 py-4">Wilayah</th>
                                    <th class="px-6 py-4">Plafon Pinjaman</th>
                                    <th class="px-6 py-4 text-center">Status</th>
                                    <th class="px-6 py-4">Diinput Oleh</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($nasabahs as $nasabah)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-900">{{ $nasabah->nama_lengkap }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5">NIP: {{ $nasabah->nip }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-slate-700">
                                        {{ $nasabah->instansi->nama_instansi ?? 'Tidak Diketahui' }}
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-700">{{ $nasabah->kota_kabupaten ?? '-' }}</div>
                                        <div class="text-[10px] text-slate-400 uppercase tracking-wider mt-0.5">{{ $nasabah->provinsi ?? '-' }}</div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded border border-emerald-100">
                                            Rp {{ number_format($nasabah->nominal_pinjaman, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($nasabah->status_pengajuan == 'disetujui')
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-800 tracking-widest">Disetujui</span>
                                        @elseif($nasabah->status_pengajuan == 'ditolak')
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-red-100 text-red-800 tracking-widest">Ditolak</span>
                                        @elseif($nasabah->status_pengajuan == 'diproses_bank')
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-blue-100 text-blue-800 tracking-widest">Di Bank</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-100 text-amber-800 tracking-widest">Pending</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-xs font-semibold text-slate-500">
                                        {{ $nasabah->marketing->name ?? 'Sistem' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('admin.nasabah.show', $nasabah->id) }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-600 hover:text-white rounded font-bold text-xs transition">
                                            Verifikasi
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-500 bg-slate-50">
                                        Belum ada antrean pengajuan dari Marketing.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($nasabahs->hasPages())
                        <div class="mt-6">{{ $nasabahs->links() }}</div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>