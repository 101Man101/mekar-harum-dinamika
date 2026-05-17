<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Master Data Bank</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-bold mb-4">Tambah Bank Baru</h3>
                    <form action="{{ route('admin.bank.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <x-input-label for="nama_bank" value="Nama Bank" />
                            <x-text-input id="nama_bank" name="nama_bank" type="text" class="mt-1 block w-full" required />
                        </div>
                        <x-primary-button>Simpan Bank</x-primary-button>
                    </form>
                </div>

                <div class="md:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b text-gray-400 uppercase text-xs">
                                <th class="py-3 px-4">No</th>
                                <th class="py-3 px-4">Nama Bank</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($banks as $index => $bank)
                            <tr class="border-b hover:bg-gray-50 text-sm">
                                <td class="py-3 px-4">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 font-bold uppercase">{{ $bank->nama_bank }}</td>
                                <td class="py-3 px-4 text-center">
                                    <form action="{{ route('admin.bank.destroy', $bank->id) }}" method="POST" onsubmit="return confirm('Hapus bank ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-500 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>