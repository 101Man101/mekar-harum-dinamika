<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-2">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                {{ __('Tambah Akun Pegawai') }}
            </h2>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-slate-100 border border-slate-200 rounded-lg font-bold text-xs text-slate-600 uppercase tracking-widest hover:bg-slate-200 transition-colors shadow-sm">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200 p-8">
                
                <!-- PERHATIKAN: enctype="multipart/form-data" WAJIB untuk upload file -->
                <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Bagian Upload Foto Profil -->
                    <div class="mb-8 pb-8 border-b border-slate-100">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Foto Profil Pegawai <span class="text-xs text-slate-400 font-normal">(Opsional)</span></label>
                        <div class="flex items-center gap-6">
                            <div class="w-24 h-24 rounded-full bg-slate-50 border-2 border-dashed border-slate-300 flex items-center justify-center text-slate-400 shrink-0 overflow-hidden" id="preview-container">
                                <svg id="default-icon" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <img id="image-preview" class="w-full h-full object-cover hidden" alt="Preview">
                            </div>
                            <div class="flex-1">
                                <input type="file" name="foto_profil" id="foto_profil" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(this)" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-colors">
                                <p class="mt-2 text-xs text-slate-400">Format yang diizinkan: JPG, JPEG, PNG. Maksimal ukuran 2MB.</p>
                                @error('foto_profil') <span class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Grid Data Diri Pegawai -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- NIK Pegawai -->
                        <div>
                            <label for="nik" class="block text-sm font-bold text-slate-700 mb-1">NIK / ID Pegawai</label>
                            <input type="text" name="nik" id="nik" value="{{ old('nik') }}" required class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm placeholder-slate-300" placeholder="Contoh: MHD-2026-001">
                            @error('nik') <span class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Nama Lengkap -->
                        <div>
                            <label for="name" class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm placeholder-slate-300" placeholder="Masukkan nama lengkap">
                            @error('name') <span class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-bold text-slate-700 mb-1">Alamat Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm placeholder-slate-300" placeholder="nama@mekar.co.id">
                            @error('email') <span class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Nomor HP -->
                        <div>
                            <label for="nomor_hp" class="block text-sm font-bold text-slate-700 mb-1">Nomor Handphone (WA)</label>
                            <input type="text" name="nomor_hp" id="nomor_hp" value="{{ old('nomor_hp') }}" required class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm placeholder-slate-300" placeholder="08xxxxxxxxxx">
                            @error('nomor_hp') <span class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Hak Akses (Role) -->
                        <div>
                            <label for="role" class="block text-sm font-bold text-slate-700 mb-1">Hak Akses (Jabatan)</label>
                            <select name="role" id="role" required class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm font-semibold text-slate-700">
                                <option value="">-- Pilih Jabatan --</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role') <span class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-bold text-slate-700 mb-1">Password Baru</label>
                            <input type="password" name="password" id="password" required class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm placeholder-slate-300" placeholder="Minimal 8 karakter">
                            @error('password') <span class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-8 pt-5 border-t border-slate-100 flex justify-end gap-3">
                        <button type="submit" class="px-8 py-2.5 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 shadow-md transition-all text-sm flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            Simpan Data Pegawai
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Script untuk Live Preview Foto -->
    <script>
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            const icon = document.getElementById('default-icon');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    icon.classList.add('hidden');
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = '';
                preview.classList.add('hidden');
                icon.classList.remove('hidden');
            }
        }
    </script>
</x-app-layout>