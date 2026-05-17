<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-2">
            <span class="text-indigo-600">🧮</span> {{ __('Simulasi Pinjaman Nasabah') }}
        </h2>
    </x-slot>

    <div class="py-12" 
         x-data="{
            plafon: 50000000,
            tenor: 12,
            bungaTahunan: 10,
            
            // Perhitungan Flat Rate
            get pokokPerBulan() {
                return this.plafon / this.tenor;
            },
            get bungaPerBulan() {
                return (this.plafon * (this.bungaTahunan / 100)) / 12;
            },
            get cicilanPerBulan() {
                return this.pokokPerBulan + this.bungaPerBulan;
            },
            get totalBunga() {
                return this.bungaPerBulan * this.tenor;
            },
            get totalBayar() {
                return Number(this.plafon) + Number(this.totalBunga);
            },
            
            // Format Mata Uang Rupiah
            formatRp(angka) {
                return new Intl.NumberFormat('id-ID', { 
                    style: 'currency', 
                    currency: 'IDR', 
                    minimumFractionDigits: 0 
                }).format(angka);
            }
         }">
         
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-indigo-50 border border-indigo-100 p-6 rounded-2xl shadow-sm">
                <p class="text-indigo-800 font-medium">
                    💡 Gunakan kalkulator ini untuk memberikan estimasi cicilan kepada nasabah. Perhitungan ini menggunakan sistem <strong>Bunga Flat</strong> (bunga tetap setiap bulan) yang umum digunakan pada kredit pegawai.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- KOTAK KIRI: INPUT DATA -->
                <div class="lg:col-span-5 bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-slate-200">
                    <h3 class="text-xl font-black text-slate-800 mb-6 border-b border-slate-100 pb-4">Parameter Pinjaman</h3>
                    
                    <div class="space-y-6">
                        <!-- Input Plafon -->
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Nominal Pinjaman (Plafon)</label>
                            <div class="flex items-center shadow-sm rounded-xl overflow-hidden border border-slate-300 focus-within:border-indigo-500 focus-within:ring-2 focus-within:ring-indigo-200 transition-all">
                                <span class="bg-slate-50 text-slate-500 px-4 py-3 border-r border-slate-200 font-bold">Rp</span>
                                <input type="number" x-model="plafon" class="block w-full border-0 focus:ring-0 text-lg font-bold text-slate-900 py-3" placeholder="Contoh: 50000000">
                            </div>
                        </div>

                        <!-- Input Tenor -->
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Lama Cicilan (Tenor)</label>
                            <select x-model="tenor" class="block w-full border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 rounded-xl shadow-sm text-lg font-bold text-slate-900 py-3 cursor-pointer">
                                <option value="12">12 Bulan (1 Tahun)</option>
                                <option value="24">24 Bulan (2 Tahun)</option>
                                <option value="36">36 Bulan (3 Tahun)</option>
                                <option value="48">48 Bulan (4 Tahun)</option>
                                <option value="60">60 Bulan (5 Tahun)</option>
                            </select>
                        </div>

                        <!-- Input Bunga -->
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Suku Bunga Tahunan (Flat)</label>
                            <div class="flex items-center shadow-sm rounded-xl overflow-hidden border border-slate-300 focus-within:border-indigo-500 focus-within:ring-2 focus-within:ring-indigo-200 transition-all">
                                <input type="number" step="0.1" x-model="bungaTahunan" class="block w-full border-0 focus:ring-0 text-lg font-bold text-slate-900 py-3 text-right">
                                <span class="bg-slate-50 text-slate-500 px-4 py-3 border-l border-slate-200 font-bold">%</span>
                            </div>
                            <p class="text-[10px] uppercase font-bold tracking-widest text-slate-400 mt-2 text-right">Estimasi per bulan: <span x-text="(bungaTahunan/12).toFixed(2)"></span>%</p>
                        </div>
                    </div>
                </div>

                <!-- KOTAK KANAN: HASIL SIMULASI -->
                <div class="lg:col-span-7 space-y-6">
                    
                    <!-- Box Hasil Utama -->
                    <div class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-blue-900 p-8 md:p-10 rounded-3xl shadow-lg text-white relative overflow-hidden">
                        <!-- Pola Hiasan Background -->
                        <div class="absolute -right-20 -top-20 w-64 h-64 bg-white opacity-5 rounded-full blur-2xl"></div>
                        <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-indigo-500 opacity-20 rounded-full blur-xl"></div>
                        
                        <div class="relative z-10 text-center">
                            <p class="text-indigo-200 font-bold uppercase tracking-widest text-sm mb-2">Estimasi Cicilan per Bulan</p>
                            <h1 class="text-5xl md:text-6xl font-black text-white tracking-tight" x-text="formatRp(cicilanPerBulan)"></h1>
                            <p class="text-indigo-300 font-medium mt-3">Selama <strong class="text-white" x-text="tenor"></strong> bulan</p>
                        </div>
                    </div>

                    <!-- Box Rincian -->
                    <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-slate-200">
                        <h3 class="text-lg font-black text-slate-800 mb-6 border-b border-slate-100 pb-4">Rincian Perhitungan</h3>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-2 border-b border-slate-50 border-dashed">
                                <span class="text-slate-500 font-medium">Cicilan Pokok per Bulan</span>
                                <span class="text-slate-800 font-bold" x-text="formatRp(pokokPerBulan)"></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-slate-50 border-dashed">
                                <span class="text-slate-500 font-medium">Cicilan Bunga per Bulan</span>
                                <span class="text-rose-500 font-bold" x-text="formatRp(bungaPerBulan)"></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-slate-50 border-dashed">
                                <span class="text-slate-500 font-medium">Total Bunga Keseluruhan</span>
                                <span class="text-slate-800 font-bold" x-text="formatRp(totalBunga)"></span>
                            </div>
                            <div class="flex justify-between items-center py-4 mt-2 bg-slate-50 px-4 rounded-xl">
                                <span class="text-slate-700 font-black uppercase tracking-widest text-xs">Total Pembayaran</span>
                                <span class="text-indigo-700 font-black text-xl" x-text="formatRp(totalBayar)"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="text-right">
                        <a href="{{ route('nasabah.create') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-emerald-500 border border-transparent rounded-xl font-black text-sm text-white uppercase tracking-widest hover:bg-emerald-600 active:bg-emerald-700 transition-all shadow-md hover:shadow-lg hover:-translate-y-1">
                            Lanjutkan Buat Pengajuan &rarr;
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>