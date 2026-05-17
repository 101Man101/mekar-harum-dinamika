<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">{{ __('Edit Kecamatan') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden p-8">
                
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit: {{ $kecamatan->nama_kecamatan }}</h1>
                        <p class="text-sm text-slate-500 mt-1">Perbarui informasi administratif tingkat tiga.</p>
                    </div>
                </div>

                <form action="{{ route('admin.kecamatan.update', $kecamatan->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">Kota Induk <span class="text-rose-500">*</span></label>
                            <select name="kota_id" required class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors cursor-pointer">
                                @foreach($kotas as $kota)
                                    <option value="{{ $kota->id }}" {{ $kecamatan->kota_id == $kota->id ? 'selected' : '' }}>
                                        {{ $kota->nama_kota }} ({{ $kota->provinsi->nama_provinsi }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">Nama Kecamatan <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_kecamatan" value="{{ $kecamatan->nama_kecamatan }}" required class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">Kode Kecamatan</label>
                            <input type="text" name="kode_kecamatan" value="{{ $kecamatan->kode_kecamatan }}" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">Status <span class="text-rose-500">*</span></label>
                            <select name="status" required class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors cursor-pointer">
                                <option value="Aktif" {{ $kecamatan->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Non-Aktif" {{ $kecamatan->status == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">Keterangan</label>
                        <textarea name="keterangan" rows="3" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors resize-none">{{ $kecamatan->keterangan }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4">
                        <a href="{{ route('admin.kecamatan.index') }}" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">Batal</a>
                        <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-indigo-600 rounded-lg shadow-md hover:bg-indigo-700 transition-all duration-200 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>