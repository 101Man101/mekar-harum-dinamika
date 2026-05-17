<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-2">
                Detail Pengajuan Nasabah
            </h2>
            <div class="flex gap-2">
                <a href="{{ Auth::user()->hasRole('admin') ? route('admin.nasabah.index') : route('nasabah.index') }}" class="px-4 py-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
                
                @if(Auth::user()->hasRole('admin') || Auth::id() == $nasabah->user_id)
                <a href="{{ route('nasabah.edit', $nasabah->id) }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit Data
                </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Banner Status Header -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-4">
                    @if($nasabah->foto_nasabah)
                        <img src="{{ asset('storage/' . $nasabah->foto_nasabah) }}" alt="Foto" class="w-16 h-16 rounded-full object-cover border-4 border-slate-50 shadow-sm">
                    @else
                        <div class="w-16 h-16 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-2xl border-4 border-white shadow-sm">
                            {{ substr($nasabah->nama_lengkap, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <h3 class="text-2xl font-black text-slate-800">{{ $nasabah->nama_lengkap }}</h3>
                        <p class="text-slate-500 text-sm font-medium mt-1">NIK: {{ $nasabah->nip }} • Diinput oleh: <span class="text-indigo-600">{{ $nasabah->marketing ? $nasabah->marketing->name : 'Sistem' }}</span></p>
                    </div>
                </div>

                <div class="text-right">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Status Saat Ini</p>
                    @if($nasabah->status_pengajuan == 'disetujui')
                        <span class="px-4 py-2 bg-emerald-100 text-emerald-700 text-sm font-bold rounded-xl border border-emerald-200">✅ Disetujui</span>
                    @elseif($nasabah->status_pengajuan == 'ditolak')
                        <span class="px-4 py-2 bg-rose-100 text-rose-700 text-sm font-bold rounded-xl border border-rose-200">❌ Ditolak</span>
                    @elseif($nasabah->status_pengajuan == 'diproses_bank')
                        <span class="px-4 py-2 bg-blue-100 text-blue-700 text-sm font-bold rounded-xl border border-blue-200">🏦 Diproses Bank</span>
                    @else
                        <span class="px-4 py-2 bg-amber-100 text-amber-700 text-sm font-bold rounded-xl border border-amber-200">⏳ Menunggu Verifikasi</span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kolom Kiri: Informasi Data Teks (Takes 1 Column on Desktop) -->
                <div class="space-y-6">
                    
                    <!-- Kartu Info Personal & Wilayah -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                        <h4 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4 flex items-center gap-2">
                            <span class="text-indigo-500">📄</span> Informasi Personal
                        </h4>
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase">Nomor Induk Kependudukan</p>
                                <p class="text-slate-800 font-semibold">{{ $nasabah->nip }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase">Nomor WhatsApp / HP</p>
                                <p class="text-slate-800 font-semibold">{{ $nasabah->nomor_hp }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase">Provinsi</p>
                                <p class="text-slate-800 font-semibold">{{ $nasabah->provinsi }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase">Kota/Kabupaten</p>
                                <p class="text-slate-800 font-semibold">{{ $nasabah->kota_kabupaten }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase">Kecamatan</p>
                                <p class="text-slate-800 font-semibold">{{ $nasabah->kecamatan_kelurahan }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Info Keuangan -->
                    <div class="bg-gradient-to-br from-indigo-50 to-white p-6 rounded-2xl border border-indigo-100 shadow-sm">
                        <h4 class="text-base font-bold text-indigo-900 border-b border-indigo-100 pb-3 mb-4 flex items-center gap-2">
                            <span class="text-amber-500">💰</span> Data Finansial
                        </h4>
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs font-bold text-indigo-400 uppercase">Nominal Pengajuan</p>
                                <p class="text-2xl text-indigo-700 font-black tracking-tight">Rp {{ number_format($nasabah->nominal_pinjaman, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-indigo-400 uppercase">Bank Pencairan</p>
                                <p class="text-indigo-900 font-semibold">{{ $nasabah->bank ? $nasabah->bank->nama_bank : 'Belum Ditentukan' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-indigo-400 uppercase">Tanggal Input Sistem</p>
                                <p class="text-indigo-900 font-semibold">{{ $nasabah->created_at->format('d M Y, H:i') }} WIB</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Kolom Kanan: Dokumen Lampiran (Takes 2 Columns on Desktop) -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                        <h4 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4 flex items-center gap-2">
                            <span class="text-emerald-500">📎</span> Dokumen Syarat Terlampir
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Preview KTP -->
                            <div>
                                <p class="text-sm font-bold text-slate-700 mb-2">Scan KTP</p>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl overflow-hidden relative group">
                                    @if($nasabah->file_ktp)
                                        @if(str_ends_with(strtolower($nasabah->file_ktp), '.pdf'))
                                            <!-- Tampilan jika KTP format PDF -->
                                            <div class="p-8 flex flex-col items-center justify-center text-center">
                                                <svg class="w-16 h-16 text-rose-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                <p class="font-bold text-slate-700">Dokumen PDF</p>
                                                <a href="{{ asset('storage/' . $nasabah->file_ktp) }}" target="_blank" class="mt-4 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg shadow-sm hover:bg-indigo-700 transition-colors">
                                                    Buka & Lihat PDF
                                                </a>
                                            </div>
                                        @else
                                            <!-- Tampilan jika KTP format Gambar -->
                                            <img src="{{ asset('storage/' . $nasabah->file_ktp) }}" alt="KTP" class="w-full h-auto max-h-64 object-contain bg-slate-100">
                                            <a href="{{ asset('storage/' . $nasabah->file_ktp) }}" target="_blank" class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                                <span class="px-4 py-2 bg-white text-slate-800 text-sm font-bold rounded-lg shadow-sm flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                    Lihat Layar Penuh
                                                </span>
                                            </a>
                                        @endif
                                    @else
                                        <div class="p-8 text-center text-slate-400 font-semibold italic">KTP tidak ditemukan</div>
                                    @endif
                                </div>
                            </div>

                            <!-- Preview Foto Nasabah -->
                            <div>
                                <p class="text-sm font-bold text-slate-700 mb-2">Pas Foto Nasabah</p>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl overflow-hidden relative group">
                                    @if($nasabah->foto_nasabah)
                                        <img src="{{ asset('storage/' . $nasabah->foto_nasabah) }}" alt="Foto Nasabah" class="w-full h-auto max-h-64 object-contain bg-slate-100">
                                        <a href="{{ asset('storage/' . $nasabah->foto_nasabah) }}" target="_blank" class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <span class="px-4 py-2 bg-white text-slate-800 text-sm font-bold rounded-lg shadow-sm flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                Lihat Layar Penuh
                                            </span>
                                        </a>
                                    @else
                                        <div class="p-8 text-center text-slate-400 font-semibold italic">Foto tidak ditemukan</div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                    
                    <!-- Admin Action Panel (Hanya muncul jika Role = Admin) -->
                    @role('admin')
                    <div class="bg-slate-800 p-6 rounded-2xl shadow-sm text-white">
                        <h4 class="text-base font-bold border-b border-slate-700 pb-3 mb-4 flex items-center gap-2">
                            <span class="text-amber-400">🛡️</span> Panel Verifikasi Admin
                        </h4>
                        <p class="text-slate-300 text-sm mb-4">Pastikan keaslian dokumen dan kecocokan data sebelum mengubah status pengajuan ini.</p>
                        
                        <form action="{{ route('admin.nasabah.update-status', $nasabah->id) }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                            @csrf
                            @method('PUT')
                            <select name="status_pengajuan" class="flex-1 rounded-lg border-slate-600 bg-slate-700 text-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm text-sm">
                                <option value="pending" {{ $nasabah->status_pengajuan == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                                <option value="diproses_bank" {{ $nasabah->status_pengajuan == 'diproses_bank' ? 'selected' : '' }}>Diproses Bank</option>
                                <option value="disetujui" {{ $nasabah->status_pengajuan == 'disetujui' ? 'selected' : '' }}>Disetujui (Cair)</option>
                                <option value="ditolak" {{ $nasabah->status_pengajuan == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                            <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
                                Update Status
                            </button>
                        </form>
                    </div>
                    @endrole

                </div>
            </div>

        </div>
    </div>
</x-app-layout>