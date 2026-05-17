<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                {{ __('Edit Pengajuan Nasabah') }}
            </h2>
            <a href="{{ route('nasabah.index') }}" class="text-sm text-slate-500 hover:text-indigo-600 transition-colors flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100">
                <!-- Perhatikan route dan method PUT di bawah ini -->
                <form action="{{ route('nasabah.update', $nasabah->id) }}" method="POST" enctype="multipart/form-data" class="p-8">
                    @csrf
                    @method('PUT')

                    <div class="mb-8 border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                                <span class="text-amber-500">✏️</span> Pembaruan Data Personal
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">Perbarui informasi nasabah. Kosongkan upload file jika tidak ingin mengubah dokumen.</p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Status Pengajuan</span>
                            <span class="px-3 py-1 mt-1 inline-block bg-slate-100 text-slate-700 text-xs font-bold rounded-full">
                                {{ strtoupper($nasabah->status_pengajuan) }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label for="nip" class="block text-sm font-semibold text-slate-700 mb-1">Nomor Induk Kependudukan (NIK/NIP) <span class="text-rose-500">*</span></label>
                            <input type="text" name="nip" id="nip" value="{{ old('nip', $nasabah->nip) }}" 
                                class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all" 
                                placeholder="16 Digit NIK" 
                                maxlength="16"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                                required>
                            @error('nip') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="nama_lengkap" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap', $nasabah->nama_lengkap) }}" 
                                class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all" 
                                placeholder="Contoh: Budi Santoso, S.Kom" 
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.\']/g, '')"
                                required>
                            @error('nama_lengkap') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="nomor_hp" class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp / HP <span class="text-rose-500">*</span></label>
                            <input type="text" name="nomor_hp" id="nomor_hp" value="{{ old('nomor_hp', $nasabah->nomor_hp) }}" 
                                class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all" 
                                placeholder="08123456789" 
                                maxlength="15"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                required>
                            @error('nomor_hp') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="nominal_pinjaman" class="block text-sm font-semibold text-slate-700 mb-1">Nominal Pinjaman Diajukan <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-3 top-2 text-slate-500 font-bold">Rp</span>
                                <input type="number" name="nominal_pinjaman" id="nominal_pinjaman" value="{{ old('nominal_pinjaman', $nasabah->nominal_pinjaman) }}" 
                                    class="w-full pl-10 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all" 
                                    placeholder="1000000" 
                                    min="1000000"
                                    onkeydown="return event.keyCode !== 69 && event.keyCode !== 189 && event.keyCode !== 109"
                                    required>
                            </div>
                            @error('nominal_pinjaman') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="bank_id" class="block text-sm font-semibold text-slate-700 mb-1">Pilih Bank Pencairan <span class="text-slate-400 font-normal">(Opsional)</span></label>
                            <select name="bank_id" id="bank_id" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all">
                                <option value="">-- Pilih Bank --</option>
                                @foreach($banks as $bank)
                                    <option value="{{ $bank->id }}" {{ old('bank_id', $nasabah->bank_id) == $bank->id ? 'selected' : '' }}>{{ $bank->nama_bank }}</option>
                                @endforeach
                            </select>
                            @error('bank_id') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div x-data="lokasiFormEdit()" class="mb-8 p-6 bg-slate-50 rounded-xl border border-slate-200">
                        <h3 class="text-md font-bold text-slate-800 mb-4 flex items-center gap-2"><span class="text-emerald-500">📍</span> Wilayah Domisili</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Provinsi <span class="text-rose-500">*</span></label>
                                <select x-model="provinsi" @change="fetchKota" name="provinsi" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 shadow-sm">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov->nama_provinsi }}">{{ $prov->nama_provinsi }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Kota/Kabupaten <span class="text-rose-500">*</span></label>
                                <select x-model="kota" @change="fetchKecamatan" name="kota_kabupaten" :disabled="listKota.length === 0" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 shadow-sm disabled:bg-slate-200">
                                    <option value="">-- Pilih Kota --</option>
                                    <template x-for="item in listKota" :key="item.id">
                                        <!-- Perbaikan agar data lama otomatis terseleksi -->
                                        <option :value="item.nama_kota" x-text="item.nama_kota" :selected="item.nama_kota === kota"></option>
                                    </template>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Kecamatan <span class="text-rose-500">*</span></label>
                                <select x-model="kecamatan" name="kecamatan_kelurahan" :disabled="listKecamatan.length === 0" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 shadow-sm disabled:bg-slate-200">
                                    <option value="">-- Pilih Kecamatan --</option>
                                    <template x-for="item in listKecamatan" :key="item.id">
                                        <!-- Perbaikan agar data lama otomatis terseleksi -->
                                        <option :value="item.nama_kecamatan" x-text="item.nama_kecamatan" :selected="item.nama_kecamatan === kecamatan"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-md font-bold text-slate-800 mb-4 flex items-center gap-2"><span class="text-amber-500">📎</span> Dokumen Syarat</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Edit KTP -->
                            <!-- Mengirim URL KTP lama sebagai parameter untuk preview awal -->
                            <div x-data="imageViewer('{{ $nasabah->file_ktp ? asset('storage/' . $nasabah->file_ktp) : '' }}', {{ str_ends_with(strtolower($nasabah->file_ktp), '.pdf') ? 'false' : 'true' }})">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Scan KTP (PDF/JPG/PNG)</label>
                                <div class="border-2 border-dashed border-slate-300 rounded-xl p-4 text-center hover:bg-slate-50 transition-colors relative">
                                    <!-- Perhatikan 'required' dihapus, karena saat edit gambar sifatnya opsional -->
                                    <input type="file" name="file_ktp" @change="fileChosen" accept=".jpg,.jpeg,.png,.pdf" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    
                                    <div x-show="!imageUrl" class="text-slate-500 pointer-events-none">
                                        <svg class="mx-auto h-12 w-12 mb-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                        <p class="text-sm font-semibold">Klik/Seret untuk mengganti KTP</p>
                                    </div>
                                    
                                    <div x-show="imageUrl" class="pointer-events-none">
                                        <template x-if="isImage">
                                            <div class="relative">
                                                <img :src="imageUrl" class="max-h-32 mx-auto rounded shadow-sm">
                                                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity rounded">
                                                    <span class="text-white text-xs font-bold px-2 py-1 bg-black bg-opacity-50 rounded">Klik untuk ubah</span>
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="!isImage">
                                            <div class="text-indigo-600 font-semibold p-4 bg-indigo-50 rounded border border-indigo-100">
                                                File PDF KTP Tersimpan ✅ <br>
                                                <span class="text-xs text-slate-500 font-normal">Klik area ini untuk mengganti file</span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                @error('file_ktp') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                            </div>

                            <!-- Edit Foto Nasabah -->
                            <div x-data="imageViewer('{{ $nasabah->foto_nasabah ? asset('storage/' . $nasabah->foto_nasabah) : '' }}', true)">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Pas Foto Nasabah</label>
                                <div class="border-2 border-dashed border-slate-300 rounded-xl p-4 text-center hover:bg-slate-50 transition-colors relative">
                                    <!-- 'required' juga dihapus di sini -->
                                    <input type="file" name="foto_nasabah" @change="fileChosen" accept=".jpg,.jpeg,.png" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    
                                    <div x-show="!imageUrl" class="text-slate-500 pointer-events-none">
                                        <svg class="mx-auto h-12 w-12 mb-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <p class="text-sm font-semibold">Klik/Seret untuk mengganti foto</p>
                                    </div>
                                    
                                    <div x-show="imageUrl" class="pointer-events-none">
                                        <div class="relative">
                                            <img :src="imageUrl" class="max-h-32 mx-auto rounded shadow-sm">
                                            <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity rounded">
                                                <span class="text-white text-xs font-bold px-2 py-1 bg-black bg-opacity-50 rounded">Klik untuk ubah</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @error('foto_nasabah') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                            </div>

                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('nasabah.index') }}" class="px-5 py-2.5 text-sm font-semibold text-slate-600 bg-white border border-slate-300 rounded-lg shadow-sm hover:bg-slate-50 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-amber-500 rounded-lg shadow-sm hover:bg-amber-600 focus:ring-4 focus:ring-amber-100 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Logika Dropdown Wilayah KHUSUS EDIT (Auto-fetch saat pertama kali diload)
        function lokasiFormEdit() {
            return {
                provinsi: '{{ old('provinsi', $nasabah->provinsi) }}',
                kota: '{{ old('kota_kabupaten', $nasabah->kota_kabupaten) }}',
                kecamatan: '{{ old('kecamatan_kelurahan', $nasabah->kecamatan_kelurahan) }}',
                listKota: [],
                listKecamatan: [],
                
                // init() otomatis dijalankan Alpine.js saat komponen dirender
                init() {
                    if (this.provinsi) {
                        fetch('/api/get-kota/' + this.provinsi)
                            .then(res => res.json())
                            .then(data => {
                                this.listKota = data;
                                // Setelah kota di-fetch, fetch kecamatan jika kota sudah ada isinya
                                if (this.kota) {
                                    fetch('/api/get-kecamatan/' + this.kota)
                                        .then(res => res.json())
                                        .then(data => this.listKecamatan = data);
                                }
                            });
                    }
                },

                fetchKota() {
                    this.kota = ''; 
                    this.kecamatan = ''; 
                    this.listKecamatan = [];
                    if(!this.provinsi) { this.listKota = []; return; }
                    
                    fetch('/api/get-kota/' + this.provinsi)
                        .then(res => res.json())
                        .then(data => this.listKota = data);
                },
                
                fetchKecamatan() {
                    this.kecamatan = '';
                    if(!this.kota) { this.listKecamatan = []; return; }
                    
                    fetch('/api/get-kecamatan/' + this.kota)
                        .then(res => res.json())
                        .then(data => this.listKecamatan = data);
                }
            }
        }

        // Logika Preview Gambar dengan dukungan Data Lama
        function imageViewer(initialUrl = '', initialIsImage = true) {
            return {
                imageUrl: initialUrl,
                isImage: initialIsImage,
                fileChosen(event) {
                    this.fileToDataUrl(event, src => this.imageUrl = src)
                },
                fileToDataUrl(event, callback) {
                    if (!event.target.files.length) return;
                    let file = event.target.files[0];
                    
                    this.isImage = file.type.startsWith('image/');
                    
                    let reader = new FileReader();
                    reader.readAsDataURL(file);
                    reader.onload = e => callback(e.target.result);
                },
            }
        }
    </script>
    @endpush
</x-app-layout>