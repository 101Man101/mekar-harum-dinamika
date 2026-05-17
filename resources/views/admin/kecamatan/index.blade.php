<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Master Kecamatan & Kelurahan') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 sm:p-10 space-y-6">

                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Kecamatan</h1>
                        <p class="text-sm text-slate-500 mt-1">Kelola data administratif tingkat tiga yang terhubung dengan Kota/Kabupaten.</p>
                    </div>

                    <a href="{{ route('admin.kecamatan.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-lg shadow-md shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Kecamatan
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-extrabold tracking-wider border-b border-slate-200">
                                <tr>
                                    <th class="px-6 py-4 text-center w-16">ID</th>
                                    <th class="px-6 py-4">Kecamatan</th>
                                    <th class="px-6 py-4">Kota/Kabupaten Induk</th>
                                    <th class="px-6 py-4 text-center">Status</th>
                                    <th class="px-6 py-4 text-center w-32">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($kecamatans as $kec)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-4 text-center font-bold text-slate-500">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 font-bold text-slate-900 text-base">
                                            {{ $kec->nama_kecamatan }}
                                            <div class="text-[10px] text-slate-400 tracking-tighter">{{ $kec->kode_kecamatan ?? '-' }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-slate-700">{{ $kec->kota->nama_kota }}</div>
                                            <div class="text-xs text-slate-500">{{ $kec->kota->provinsi->nama_provinsi }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $kec->status == 'Aktif' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-rose-50 text-rose-600 border-rose-100' }} border">
                                                {{ $kec->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('admin.kecamatan.edit', $kec->id) }}" class="p-2 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-lg transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </a>
                                                <form action="{{ route('admin.kecamatan.destroy', $kec->id) }}" method="POST" onsubmit="return confirm('Hapus data kecamatan ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="p-2 bg-rose-50 text-rose-500 hover:bg-rose-100 rounded-lg transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-6 py-10 text-center text-slate-400 italic">Belum ada data kecamatan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-slate-50 p-4 border-t border-slate-200">
                        {{ $kecamatans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>