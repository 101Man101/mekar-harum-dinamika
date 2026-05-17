<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                {{ __('Input Pengajuan Nasabah Baru') }}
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
                <form action="{{ route('nasabah.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
                    @csrf

                    <div class="mb-8 border-b border-slate-100 pb-4">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            <span class="text-indigo-500">📝</span> Data Personal Nasabah
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">Pastikan data yang diinputkan sesuai dengan dokumen KTP asli.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label for="nip" class="block text-sm font-semibold text-slate-700 mb-1">Nomor Induk Kependudukan (NIK/NIP) <span class="text-rose-500">*</span></label>
                            <input type="text" name="nip" id="nip" value="{{ old('nip') }}" 
                                class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all" 
                                placeholder="16 Digit NIK" 
                                maxlength="16"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                                required>
                            @error('nip') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="nama_lengkap" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap') }}" 
                                class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all" 
                                placeholder="Contoh: Budi Santoso, S.Kom" 
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.\']/g, '')"
                                required>
                            @error('nama_lengkap') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="nomor_hp" class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp / HP <span class="text-rose-500">*</span></label>
                            <input type="text" name="nomor_hp" id="nomor_hp" value="{{ old('nomor_hp') }}" 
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
                                <input type="text" name="nominal_pinjaman" id="nominal_pinjaman" value="{{ old('nominal_pinjaman') }}" 
                                    class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all" 
                                    placeholder="Rp 0" 
                                    required>
                            </div>
                            <p id="error-plafon" class="text-red-500 text-xs mt-1 font-medium hidden">
                                Peringatan: Maksimal pengajuan adalah Rp 500.000.000
                            </p>
                            @error('nominal_pinjaman') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label for="bank_id" class="block text-sm font-semibold text-slate-700 mb-1">Pilih Bank Pencairan <span class="text-slate-400 font-normal">(Opsional)</span></label>
                            <select name="bank_id" id="bank_id" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-all">
                                <option value="">-- Pilih Bank --</option>
                                @foreach($banks as $bank)
                                    <option value="{{ $bank->id }}" {{ old('bank_id') == $bank->id ? 'selected' : '' }}>{{ $bank->nama_bank }}</option>
                                @endforeach
                            </select>
                            @error('bank_id') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div x-data="lokasiForm()" class="mb-8 p-6 bg-slate-50 rounded-xl border border-slate-200">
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
                                        <option :value="item.nama_kota" x-text="item.nama_kota"></option>
                                    </template>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Kecamatan <span class="text-rose-500">*</span></label>
                                <select x-model="kecamatan" name="kecamatan_kelurahan" :disabled="listKecamatan.length === 0" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 shadow-sm disabled:bg-slate-200">
                                    <option value="">-- Pilih Kecamatan --</option>
                                    <template x-for="item in listKecamatan" :key="item.id">
                                        <option :value="item.nama_kecamatan" x-text="item.nama_kecamatan"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-md font-bold text-slate-800 mb-4 flex items-center gap-2"><span class="text-amber-500">📎</span> Dokumen Syarat</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div x-data="imageViewer()">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Scan KTP (PDF/JPG/PNG) <span class="text-rose-500">*</span></label>
                                <div class="border-2 border-dashed border-slate-300 rounded-xl p-4 text-center hover:bg-slate-50 transition-colors relative">
                                    <input type="file" name="file_ktp" @change="fileChosen" accept=".jpg,.jpeg,.png,.pdf" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required>
                                    <div x-show="!imageUrl" class="text-slate-500 pointer-events-none">
                                        <svg class="mx-auto h-12 w-12 mb-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                        <p class="text-sm font-semibold">Klik atau seret file KTP ke sini</p>
                                        <p class="text-xs text-slate-400 mt-1">Maks. 2MB</p>
                                    </div>
                                    <div x-show="imageUrl" class="pointer-events-none">
                                        <template x-if="isImage">
                                            <img :src="imageUrl" class="max-h-32 mx-auto rounded shadow-sm">
                                        </template>
                                        <template x-if="!isImage">
                                            <div class="text-indigo-600 font-semibold p-4 bg-indigo-50 rounded">File PDF Terpilih ✅</div>
                                        </template>
                                    </div>
                                </div>
                                @error('file_ktp') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                            </div>

                            <div x-data="imageViewer()">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Pas Foto Nasabah <span class="text-rose-500">*</span></label>
                                <div class="border-2 border-dashed border-slate-300 rounded-xl p-4 text-center hover:bg-slate-50 transition-colors relative">
                                    <input type="file" name="foto_nasabah" @change="fileChosen" accept=".jpg,.jpeg,.png" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required>
                                    <div x-show="!imageUrl" class="text-slate-500 pointer-events-none">
                                        <svg class="mx-auto h-12 w-12 mb-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <p class="text-sm font-semibold">Klik atau seret pas foto ke sini</p>
                                        <p class="text-xs text-slate-400 mt-1">JPG/PNG. Maks. 2MB</p>
                                    </div>
                                    <div x-show="imageUrl" class="pointer-events-none">
                                        <img :src="imageUrl" class="max-h-32 mx-auto rounded shadow-sm">
                                    </div>
                                </div>
                                @error('foto_nasabah') <span class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</span> @enderror
                            </div>

                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="reset" class="px-5 py-2.5 text-sm font-semibold text-slate-600 bg-white border border-slate-300 rounded-lg shadow-sm hover:bg-slate-50 transition-colors">
                            Reset Form
                        </button>
                        <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 rounded-lg shadow-sm hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-100 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Pengajuan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Logika Dropdown Wilayah dengan Alpine.js
        function lokasiForm() {
            return {
                provinsi: '{{ old('provinsi') }}',
                kota: '{{ old('kota_kabupaten') }}',
                kecamatan: '{{ old('kecamatan_kelurahan') }}',
                listKota: [],
                listKecamatan: [],
                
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

        // Logika Preview Gambar dengan Alpine.js
        function imageViewer() {
            return {
                imageUrl: '',
                isImage: false,
                fileChosen(event) {
                    this.fileToDataUrl(event, src => this.imageUrl = src)
                },
                fileToDataUrl(event, callback) {
                    if (! event.target.files.length) return
                    let file = event.target.files[0];
                    
                    // Cek apakah file adalah gambar
                    this.isImage = file.type.startsWith('image/');
                    
                    let reader = new FileReader();
                    reader.readAsDataURL(file);
                    reader.onload = e => callback(e.target.result);
                },
            }
        }

        // TAMBAHAN: Logika Format Rupiah & Limit Plafon
        document.addEventListener('DOMContentLoaded', function() {
            const nominalInput = document.getElementById('nominal_pinjaman');
            const errorPlafon = document.getElementById('error-plafon');

            // 1. Format saat halaman dimuat (jika ada nilai old)
            if(nominalInput.value) {
                nominalInput.value = formatRupiah(nominalInput.value, 'Rp ');
            }

            // 2. Format saat mengetik
            nominalInput.addEventListener('keyup', function(e) {
                let val = this.value.replace(/[^,\d]/g, '').toString();
                let rawVal = parseInt(val.replace(/\./g, '')) || 0;

                // Batasi maksimal 500.000.000
                if (rawVal > 500000000) {
                    rawVal = 500000000;
                    val = rawVal.toString();
                    errorPlafon.classList.remove('hidden');
                } else {
                    errorPlafon.classList.add('hidden');
                }

                this.value = formatRupiah(val, 'Rp ');
            });

            function formatRupiah(angka, prefix) {
                let number_string = angka.replace(/[^,\d]/g, '').toString(),
                    split         = number_string.split(','),
                    sisa          = split[0].length % 3,
                    rupiah        = split[0].substr(0, sisa),
                    ribuan        = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    let separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                return prefix == undefined ? rupiah : (rupiah ? 'Rp ' + rupiah : '');
            }
        });
    </script>
    @endpush
</x-app-layout>