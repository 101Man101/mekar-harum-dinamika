<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-2">
            <span class="text-emerald-500">💸</span> {{ __('Pencairan Saldo Insentif') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-xl flex items-center gap-3 shadow-sm">
                    <span class="text-xl">🎉</span>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-6 py-4 rounded-xl flex items-center gap-3 shadow-sm">
                    <span class="text-xl">⚠️</span>
                    <span class="font-bold text-sm">{{ session('error') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 relative overflow-hidden transition-transform hover:-translate-y-1">
                    <div class="relative z-10">
                        <div class="text-xs font-bold text-slate-400 mb-1 uppercase tracking-widest flex items-center gap-2">
                            Total Pinjaman Cair (All Time)
                        </div>
                        <div class="text-3xl font-black tracking-tight text-slate-800">Rp {{ number_format($totalCairKeseluruhan, 0, ',', '.') }}</div>
                        
                        <div class="mt-4 flex flex-col gap-1 border-t border-slate-100 pt-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500 font-medium">Total Hak Komisi (1%)</span>
                                <span class="font-bold text-slate-700">Rp {{ number_format($totalHakInsentif, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500 font-medium">Sudah Ditarik/Pending</span>
                                <span class="font-bold text-rose-500">- Rp {{ number_format($totalSudahDitarik, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden transition-transform hover:-translate-y-1 flex flex-col justify-center">
                    <div class="absolute right-0 top-0 opacity-10 transform translate-x-4 -translate-y-4">
                        <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="text-sm font-bold opacity-80 mb-1 uppercase tracking-widest text-emerald-100 flex items-center gap-2">
                            Saldo Insentif Tersedia
                        </div>
                        <div class="text-5xl font-black tracking-tight text-yellow-300 drop-shadow-md">Rp {{ number_format($saldoInsentif, 0, ',', '.') }}</div>
                    </div>
                </div>

            </div>

            <div class="bg-white p-8 md:p-10 rounded-2xl shadow-sm border border-slate-200 text-center">
                
                @if($saldoInsentif > 0)
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-100 text-indigo-500 mb-4 shadow-inner">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 mb-2">Cairkan Saldo Sekarang!</h3>
                    <p class="text-slate-500 max-w-md mx-auto mb-8">Anda memiliki saldo insentif yang bisa ditarik. Klik tombol di bawah ini untuk mengirimkan permintaan penarikan dana ke Admin.</p>
                    
                    <form action="{{ route('insentif.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="periode" value="{{ $periode }}">
                        
                        <button type="submit" onclick="return confirm('Tarik seluruh saldo sebesar Rp {{ number_format($saldoInsentif, 0, ',', '.') }} sekarang?')" class="cursor-pointer px-8 py-3.5 bg-indigo-600 text-white font-black rounded-xl shadow-md hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 transition-all uppercase tracking-widest text-sm flex items-center gap-2 mx-auto relative z-20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Tarik Saldo Rp {{ number_format($saldoInsentif, 0, ',', '.') }}
                        </button>
                    </form>

                @else
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 text-slate-400 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4M12 20V4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 mb-2">Saldo Insentif Kosong</h3>
                    <p class="text-slate-500 max-w-md mx-auto">Anda belum memiliki saldo insentif yang bisa ditarik. Terus semangat mencari nasabah agar saldo Anda bertambah!</p>
                @endif
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-lg font-black text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        Riwayat Penarikan Saldo
                    </h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-widest border-b border-slate-200">
                                <th class="p-4 font-bold">Tanggal Tarik</th>
                                <th class="p-4 font-bold">Nominal Penarikan</th>
                                <th class="p-4 font-bold">Status</th>
                                <th class="p-4 font-bold">Catatan Admin</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                            @forelse($riwayatInsentif as $riwayat)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="p-4 font-black text-indigo-900">{{ $riwayat->created_at->format('d M Y') }}</td>
                                    <td class="p-4 font-black text-emerald-600 bg-emerald-50/30">Rp {{ number_format($riwayat->nominal_insentif, 0, ',', '.') }}</td>
                                    <td class="p-4">
                                        @if($riwayat->status == 'pending')
                                            <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-600 px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-widest border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending
                                            </span>
                                        @elseif($riwayat->status == 'disetujui')
                                            <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-widest border border-emerald-200">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Cair
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 bg-rose-50 text-rose-600 px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-widest border border-rose-200">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg> Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4 italic text-slate-500 text-xs">{{ $riwayat->catatan_admin ?? 'Menunggu review admin...' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-12 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 text-slate-400 mb-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-medium">Belum ada riwayat penarikan saldo.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>