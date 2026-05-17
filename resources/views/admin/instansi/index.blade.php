<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Master Data Instansi (Dinas)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm">
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">Tambah Instansi Baru</h3>
                            
                            <form action="{{ route('admin.instansi.store') }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap Instansi</label>
                                    <input type="text" name="nama_instansi" value="{{ old('nama_instansi') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500" required placeholder="Contoh: Dinas Pendidikan Provinsi">
                                    @error('nama_instansi') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Singkatan (Opsional)</label>
                                    <input type="text" name="singkatan" value="{{ old('singkatan') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500" placeholder="Contoh: DISDIK">
                                </div>

                                <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-2.5 rounded-lg shadow-sm hover:bg-indigo-700 transition">
                                    Simpan Instansi
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">Daftar Instansi Terdaftar</h3>
                            
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-600">
                                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                                        <tr>
                                            <th class="px-6 py-3">No</th>
                                            <th class="px-6 py-3">Nama Instansi</th>
                                            <th class="px-6 py-3">Singkatan</th>
                                            <th class="px-6 py-3 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @forelse ($instansis as $index => $inst)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-3">{{ $index + 1 }}</td>
                                            <td class="px-6 py-3 font-bold text-gray-900">{{ $inst->nama_instansi }}</td>
                                            <td class="px-6 py-3">{{ $inst->singkatan ?? '-' }}</td>
                                            <td class="px-6 py-3 text-center">
                                                <form action="{{ route('admin.instansi.destroy', $inst->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus instansi ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-xs bg-red-50 px-2 py-1 rounded">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-6 text-center text-gray-500">Belum ada data Master Instansi.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>