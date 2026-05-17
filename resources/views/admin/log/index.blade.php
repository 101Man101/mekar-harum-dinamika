<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Log Aktivitas Sistem (Audit Trail)') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ modalOpen: false, modalData: null, formatJSON(data) { return data ? JSON.stringify(data, null, 2) : '{}'; } }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                <div class="p-6 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-700">Riwayat Perubahan Data Terkini</h3>
                    <div class="text-xs text-slate-500"><span
                            class="w-2 h-2 inline-block bg-green-500 rounded-full animate-pulse mr-1"></span> Real-time
                        Monitoring</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-600">
                        <thead class="text-xs text-slate-700 uppercase bg-slate-100 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4">Waktu</th>
                                <th class="px-6 py-4">Pelaku (Aktor)</th>
                                <th class="px-6 py-4">Aktivitas</th>
                                <th class="px-6 py-4">Keterangan</th>
                                <th class="px-6 py-4 text-center">Detail Sistem</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($logs as $log)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-bold text-slate-700">
                                            {{ $log->created_at->translatedFormat('d M Y') }}
                                        </div>
                                        <div class="text-xs text-slate-500 font-medium">
                                            {{ $log->created_at->format('H:i:s') }} WIB
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-indigo-600">
                                        {{ $log->causer->name ?? 'Sistem / Guest' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($log->event == 'created')
                                            <span
                                                class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-1 rounded border border-green-200">INPUT
                                                BARU</span>
                                        @elseif($log->event == 'updated')
                                            <span
                                                class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-1 rounded border border-blue-200">UPDATE
                                                DATA</span>
                                        @elseif($log->event == 'deleted')
                                            <span
                                                class="bg-red-100 text-red-800 text-xs font-bold px-2.5 py-1 rounded border border-red-200">HAPUS
                                                DATA</span>
                                        @else
                                            <span
                                                class="bg-slate-100 text-slate-800 text-xs font-bold px-2.5 py-1 rounded border border-slate-200">{{ strtoupper($log->event) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $log->description }} pada ID: <strong>{{ $log->subject_id }}</strong>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <button @click='modalOpen = true; modalData = @json($log->properties)'
                                            class="inline-flex items-center justify-center p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-full transition"
                                            title="Lihat Data JSON">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                </path>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                        Belum ada aktivitas yang terekam sistem.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($logs->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>
        </div>

        <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">

                <div x-show="modalOpen" x-transition.opacity class="fixed inset-0 transition-opacity"
                    @click="modalOpen = false">
                    <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>
                </div>

                <div x-show="modalOpen" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative inline-block bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-2xl sm:w-full border border-slate-200">

                    <div class="bg-slate-50 px-4 py-4 border-b border-slate-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-slate-800">Detail Perubahan Data (Raw JSON)</h3>
                        <button @click="modalOpen = false"
                            class="text-slate-400 hover:text-slate-600 focus:outline-none transition">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="mt-2">
                            <p class="text-sm text-slate-500 mb-3">Berikut adalah rekaman teknis dari kolom data yang
                                mengalami perubahan dalam database:</p>

                            <div class="bg-slate-900 rounded-lg p-4 overflow-x-auto shadow-inner">
                                <pre style="color: #34d399;" class="font-mono text-sm" x-text="formatJSON(modalData)"></pre>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-4 py-4 sm:px-6 flex justify-end border-t border-slate-200">
                        <button type="button"
                            class="inline-flex justify-center items-center rounded-lg shadow-md px-5 py-2 bg-slate-800 text-sm font-bold text-white hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all"
                            @click="modalOpen = false">
                            Tutup Detail
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
