<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-2">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
            {{ __('Kalkulator Simulasi Pinjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div class="bg-white p-8 shadow-sm rounded-2xl border border-slate-200">
                    <form action="{{ route('simulasi') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Nominal Plafon (Rp)</label>
                            <input type="number" name="plafon" value="{{ old('plafon', request('plafon', 20000000)) }}" required class="w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-lg font-semibold text-slate-800 transition-colors">
                            @error('plafon')
                                <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1">Tenor (Bulan)</label>
                                <input type="number" name="tenor" value="{{ old('tenor', request('tenor', 60)) }}" required class="w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-semibold text-slate-800 transition-colors">
                                @error('tenor')
                                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1">Usia Nasabah</label>
                                <input type="number" name="usia" value="{{ old('usia', request('usia', 55)) }}" required class="w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-semibold text-slate-800 transition-colors">
                                @error('usia')
                                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Pendapatan Per Bulan (Rp)</label>
                            <input type="number" name="pendapatan" value="{{ old('pendapatan', request('pendapatan')) }}" required class="w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-lg font-semibold text-slate-800 transition-colors" placeholder="Contoh: 10000000">
                            @error('pendapatan')
                                <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full py-3.5 bg-indigo-600 text-white font-black rounded-xl shadow-md hover:bg-indigo-700 hover:-translate-y-0.5 transition-all flex justify-center items-center gap-2 mt-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            Hitung Angsuran
                        </button>
                    </form>
                </div>

                <div class="bg-gradient-to-br from-slate-800 to-slate-900 p-8 shadow-xl rounded-2xl border border-slate-700 text-white relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute top-0 right-0 p-8 opacity-10">
                        <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>

                    <div class="relative z-10">
                        <h3 class="text-sm font-bold text-indigo-300 uppercase tracking-widest mb-1">Estimasi Angsuran</h3>
                        
                        @if($hasilAngsuran)
                            <div class="text-4xl font-black text-yellow-400 tracking-tight my-4">
                                Rp {{ number_format($hasilAngsuran, 0, ',', '.') }}<span class="text-lg text-slate-400 font-normal"> /bln</span>
                            </div>
                            
                            <div class="mt-6 pt-6 border-t border-slate-700/50 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-400">Total Pinjaman</span>
                                    <span class="font-bold">Rp {{ number_format(request('plafon'), 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-400">Suku Bunga Aktif</span>
                                    <span class="font-bold text-emerald-400">{{ $bungaAktif }}% p.a</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-400">Lama Cicilan</span>
                                    <span class="font-bold">{{ request('tenor') }} Bulan</span>
                                </div>
                            </div>
                        @else
                            <div class="text-2xl font-bold text-slate-500 my-4">
                                Rp 0<span class="text-lg font-normal"> /bln</span>
                            </div>
                            <p class="text-sm text-slate-400">Silakan masukkan data pada form di samping untuk melihat estimasi perhitungan.</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>