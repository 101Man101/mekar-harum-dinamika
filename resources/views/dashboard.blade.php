<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard Statistik') }} 
            @role('marketing') 
                <span class="text-sm font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full shadow-sm ml-2 tracking-wide">(Data Personal Marketing)</span> 
            @else 
                <span class="text-sm font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full shadow-sm ml-2 tracking-wide">(Data Keseluruhan Admin)</span> 
            @endrole
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                    <div class="absolute right-0 top-0 opacity-10 transform translate-x-4 -translate-y-4">
                        <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="text-sm font-bold opacity-80 mb-1 uppercase tracking-widest text-blue-100">Total Nominal Diajukan</div>
                        <div class="text-4xl font-black tracking-tight">Rp {{ number_format($stats['total_diajukan'], 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                    <div class="absolute right-0 top-0 opacity-10 transform translate-x-4 -translate-y-4">
                        <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="text-sm font-bold opacity-80 mb-1 uppercase tracking-widest text-emerald-100">Total Pinjaman Cair (Disetujui)</div>
                        <div class="text-4xl font-black tracking-tight">Rp {{ number_format($stats['total_cair'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
                <div class="col-span-2 md:col-span-1 bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex flex-col items-center text-center hover:-translate-y-1 transition-transform">
                    <span class="text-slate-400 text-[10px] font-black tracking-widest uppercase mb-1">Nasabah Unik</span>
                    <span class="text-2xl font-black text-slate-800">{{ $stats['nasabah_unik'] }}</span>
                </div>
                <div class="col-span-2 md:col-span-1 bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex flex-col items-center text-center hover:-translate-y-1 transition-transform">
                    <span class="text-slate-400 text-[10px] font-black tracking-widest uppercase mb-1">Total Berkas</span>
                    <span class="text-2xl font-black text-slate-800">{{ $stats['total_pengajuan'] }}</span>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-sm border-b-4 border-amber-400 flex flex-col items-center text-center hover:-translate-y-1 transition-transform">
                    <span class="text-slate-400 text-[10px] font-black tracking-widest uppercase mb-1">Pending</span>
                    <span class="text-2xl font-black text-amber-500">{{ $stats['pending'] }}</span>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-sm border-b-4 border-blue-400 flex flex-col items-center text-center hover:-translate-y-1 transition-transform">
                    <span class="text-slate-400 text-[10px] font-black tracking-widest uppercase mb-1">Diproses</span>
                    <span class="text-2xl font-black text-blue-500">{{ $stats['diproses'] }}</span>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-sm border-b-4 border-emerald-400 flex flex-col items-center text-center hover:-translate-y-1 transition-transform">
                    <span class="text-slate-400 text-[10px] font-black tracking-widest uppercase mb-1">Disetujui</span>
                    <span class="text-2xl font-black text-emerald-500">{{ $stats['disetujui'] }}</span>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-sm border-b-4 border-rose-400 flex flex-col items-center text-center hover:-translate-y-1 transition-transform">
                    <span class="text-slate-400 text-[10px] font-black tracking-widest uppercase mb-1">Ditolak</span>
                    <span class="text-2xl font-black text-rose-500">{{ $stats['ditolak'] }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-gradient-to-br from-indigo-50 to-white border border-indigo-100 p-8 rounded-2xl shadow-sm flex flex-col justify-center">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-sm text-3xl border border-indigo-50">
                            👋
                        </div>
                        <div>
                            <h3 class="text-3xl font-black text-indigo-900 tracking-tight">Halo, {{ Auth::user()->name }}!</h3>
                            <p class="text-sm font-bold text-indigo-400 uppercase tracking-widest mt-1">{{ Auth::user()->getRoleNames()->first() ?? 'User' }} PT. MHD</p>
                        </div>
                    </div>
                    <p class="text-slate-600 leading-relaxed text-lg mt-2">
                        @role('marketing')
                            Tetap semangat! Grafik di bawah menunjukkan performa pengajuan dan pencapaian Anda. Pastikan kelengkapan dokumen nasabah agar peluang <strong class="text-emerald-600">Disetujui</strong> semakin besar bulan ini.
                        @else
                            Selamat datang di Pusat Kendali. Pantau akumulasi data pengajuan, sebaran wilayah, dan performa tim Marketing secara <em>real-time</em> untuk mendukung keputusan bisnis PT. MHD.
                        @endrole
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <h3 class="text-base font-bold mb-4 text-slate-800 border-b pb-2">Komposisi Berkas</h3>
                    <div class="relative" style="height:250px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <span class="text-blue-500">📈</span> Tren Pengajuan Pinjaman (Tahun {{ $tahunIni }})
                    </h3>
                    <span class="text-[10px] uppercase font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded">Semua Status</span>
                </div>
                <div class="relative" style="height:300px;">
                    <canvas id="trenBulananChart"></canvas>
                </div>
            </div>

            <div class="grid grid-cols-1 @role('admin') lg:grid-cols-2 @endrole gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                            <span class="text-emerald-500">🗺️</span> Top 5 Wilayah
                        </h3>
                        <span class="text-[10px] uppercase font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded">Cair vs Tolak</span>
                    </div>
                    <div class="relative" style="height:300px;">
                        @if(count($daerahStats) > 0)
                            <canvas id="daerahChart"></canvas>
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-slate-400 text-sm font-semibold">
                                Belum ada data wilayah.
                            </div>
                        @endif
                    </div>
                </div>

                @role('admin')
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                            <span class="text-amber-500">🏆</span> Leaderboard Marketing
                        </h3>
                        <span class="text-[10px] uppercase font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded">Berkas Cair</span>
                    </div>
                    <div class="relative" style="height:300px;">
                        @if(count($marketingStats) > 0)
                            <canvas id="marketingChart"></canvas>
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-slate-400 text-sm font-semibold">
                                Belum ada data marketing.
                            </div>
                        @endif
                    </div>
                </div>
                @endrole
            </div>

        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        Chart.defaults.font.family = "'Figtree', sans-serif";
        Chart.defaults.color = '#64748b';

        // 1. DOUGHNUT CHART (Status Pengajuan)
        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Diproses', 'Disetujui', 'Ditolak'],
                datasets: [{
                    data: [{{ $stats['pending'] }}, {{ $stats['diproses'] }}, {{ $stats['disetujui'] }}, {{ $stats['ditolak'] }}],
                    backgroundColor: ['#fbbf24', '#3b82f6', '#10b981', '#f43f5e'],
                    borderWidth: 2, borderColor: '#ffffff', hoverOffset: 6
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '75%', 
                plugins: { legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, pointStyle: 'circle' } } }
            }
        });

        // 2. LINE CHART (Tren Bulanan)
        const ctxTren = document.getElementById('trenBulananChart').getContext('2d');
        new Chart(ctxTren, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Total Pengajuan',
                    data: @json($grafikBulanan),
                    borderColor: '#6366f1', // Indigo
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    borderWidth: 3,
                    tension: 0.4, // Kurva smooth
                    fill: true,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#6366f1',
                    pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [4, 4] }, ticks: { stepSize: 1 } },
                    x: { grid: { display: false } }
                },
                plugins: { legend: { display: false } }
            }
        });

        // 3. BAR CHART (Analitik Wilayah)
        @if(count($daerahStats) > 0)
            const rawDaerahData = @json($daerahStats);
            const daerahLabels = rawDaerahData.map(d => d.provinsi);
            const daerahCair = rawDaerahData.map(d => d.cair);
            const daerahTolak = rawDaerahData.map(d => d.tolak);

            const ctxDaerah = document.getElementById('daerahChart').getContext('2d');
            new Chart(ctxDaerah, {
                type: 'bar',
                data: {
                    labels: daerahLabels,
                    datasets: [
                        { label: 'Cair', data: daerahCair, backgroundColor: '#10b981', borderRadius: 4 },
                        { label: 'Tolak', data: daerahTolak, backgroundColor: '#f43f5e', borderRadius: 4 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, grid: { borderDash: [4, 4] } }, x: { grid: { display: false } } },
                    plugins: { legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } } }
                }
            });
        @endif

        // 4. BAR CHART HORIZONTAL (Leaderboard Marketing)
        @role('admin')
            @if(count($marketingStats) > 0)
                const rawMarketingData = @json($marketingStats);
                const marketingLabels = rawMarketingData.map(m => m.marketing ? m.marketing.name : 'Unknown');
                const marketingCair = rawMarketingData.map(m => m.total_cair);

                const ctxMarketing = document.getElementById('marketingChart').getContext('2d');
                new Chart(ctxMarketing, {
                    type: 'bar',
                    data: {
                        labels: marketingLabels,
                        datasets: [{ data: marketingCair, backgroundColor: '#f59e0b', borderRadius: 4, barPercentage: 0.5 }]
                    },
                    options: {
                        indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                        scales: { x: { beginAtZero: true, grid: { borderDash: [4, 4] }, ticks: { stepSize: 1 } }, y: { grid: { display: false } } },
                        plugins: { legend: { display: false } }
                    }
                });
            @endif
        @endrole
    </script>
    @endpush
</x-app-layout>