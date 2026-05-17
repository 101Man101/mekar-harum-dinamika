<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Tambah Provinsi') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 sm:p-10 space-y-6 max-w-4xl mx-auto">
                
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tambah Provinsi Baru</h1>
                        <p class="text-sm text-slate-500 mt-1">Masukkan data tingkat provinsi untuk cakupan operasional sistem.</p>
                    </div>
                    <a href="{{ route('admin.provinsi.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-bold rounded-lg shadow-sm hover:bg-slate-50 hover:text-indigo-600 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <form action="{{ route('admin.provinsi.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="kode_provinsi" class="block text-sm font-bold text-slate-700">Kode Provinsi <span class="text-slate-400 font-normal">(Opsional)</span></label>
                                <input type="text" id="kode_provinsi" name="kode_provinsi" placeholder="Contoh: PRV-31" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors">
                            </div>

                            <div class="space-y-2">
                                <label for="nama_provinsi" class="block text-sm font-bold text-slate-700">Nama Provinsi <span class="text-rose-500">*</span></label>
                                <input type="text" id="nama_provinsi" name="nama_provinsi" required placeholder="Contoh: DKI Jakarta" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors">
                            </div>

                            <div class="space-y-2">
                                <label for="status" class="block text-sm font-bold text-slate-700">Status <span class="text-rose-500">*</span></label>
                                <select id="status" name="status" required class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors cursor-pointer">
                                    <option value="Aktif" selected>Aktif</option>
                                    <option value="Non-Aktif">Non-Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="keterangan" class="block text-sm font-bold text-slate-700">Keterangan Tambahan</label>
                            <textarea id="keterangan" name="keterangan" rows="3" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors resize-none"></textarea>
                        </div>

                        <div class="pt-6 border-t border-slate-200 flex items-center justify-end gap-3">
                            <button type="reset" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:text-slate-900 transition-colors">Reset Form</button>
                            <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-indigo-600 rounded-lg shadow-md hover:bg-indigo-700 transition-all duration-200 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Simpan Provinsi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>