<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Perusahaan - Mekar Harum Dinamika</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Open Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased overflow-x-hidden">

    <div class="bg-slate-100 border-b border-slate-200 hidden md:block">
        <div class="max-w-7xl mx-auto px-6 h-10 flex justify-end items-center text-[11px] font-bold text-slate-500 uppercase tracking-wider gap-6">
            <a href="#" class="hover:text-indigo-600 transition">Personal</a>
            <a href="#" class="hover:text-indigo-600 transition">Bisnis</a>
            <a href="#" class="text-indigo-600 font-extrabold transition border-b-2 border-indigo-600 pb-2">Tentang MHD</a>
        </div>
    </div>

    <nav class="bg-white sticky top-0 z-50 shadow-sm border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <a href="{{ url('/') }}" class="flex items-center gap-3 hover:opacity-80 transition">
                <img src="{{ asset('logo.png') }}" alt="Logo MHD" class="h-10 w-auto object-contain hidden sm:block">
                <div class="w-10 h-10 bg-slate-900 rounded-lg flex items-center justify-center text-white font-black tracking-wider shadow-md sm:hidden">
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-emerald-400">MHD</span>
                </div>
                <div class="flex flex-col justify-center">
                    <span class="text-[16px] font-bold text-slate-900 leading-none mb-1">MEKAR <span class="text-indigo-600 font-extrabold">HARUM DINAMIKA</span></span>
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest leading-none">Melayani Negeri</span>
                </div>
            </a>
            
            <div class="hidden lg:flex gap-8 font-semibold text-slate-700">
                <a href="{{ url('/') }}" class="hover:text-indigo-600 transition">Produk & Layanan</a>
                <a href="#" class="hover:text-indigo-600 transition">Simulasi Kredit</a>
                <a href="#" class="text-indigo-600 border-b-2 border-indigo-600 pb-1">Bantuan</a>
            </div>

            <div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-full hover:bg-indigo-700 transition shadow-md shadow-indigo-200 flex items-center gap-2">
                         Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-7 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-full hover:bg-indigo-700 transition shadow-md shadow-indigo-200 flex items-center gap-2">
                        Login Karyawan
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <header class="relative bg-slate-900 pt-20 pb-32 overflow-hidden border-b-4 border-emerald-500">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjEiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiLz48L3N2Zz4=')] opacity-50 pointer-events-none"></div>
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-indigo-600/20 rounded-full blur-[120px] pointer-events-none translate-x-1/3 -translate-y-1/4"></div>
        
        <div class="max-w-4xl mx-auto px-6 relative z-10 text-center">
            <span class="text-emerald-400 font-bold tracking-widest text-sm uppercase mb-4 block">Fokus Pada Pelayanan</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white leading-tight mb-6">
                Kemudahan Finansial Anda,<br>Adalah Prioritas Kami
            </h1>
            <p class="text-lg text-slate-300 font-light leading-relaxed max-w-2xl mx-auto">
                PT. Mekar Harum Dinamika (MHD) mendedikasikan diri untuk memberikan pelayanan prima. Kami hadir mendampingi para Pegawai Negeri Sipil (PNS) dalam mewujudkan rencana finansial melalui proses yang mudah, cepat, dan transparan.
            </p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-16 -mt-16 relative z-20">
        
        <div class="grid md:grid-cols-3 gap-6 mb-16">
            <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-8 hover:-translate-y-1 transition-transform duration-300">
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Pendampingan Penuh</h3>
                <p class="text-slate-600 text-sm leading-relaxed">
                    Kami memahami waktu Anda sangat berharga. Tim kami siap memberikan pendampingan langsung dalam pengumpulan berkas KTP, SK, dan Slip Gaji tanpa birokrasi yang berbelit-belit.
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-8 hover:-translate-y-1 transition-transform duration-300">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Kecepatan Pencairan</h3>
                <p class="text-slate-600 text-sm leading-relaxed">
                    Dengan sistem pra-verifikasi yang cerdas, kami memastikan berkas Anda diproses ke pihak Bank dengan tingkat akurasi tinggi, sehingga memangkas waktu tunggu hingga dana cair.
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-8 hover:-translate-y-1 transition-transform duration-300">
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Privasi Terjamin</h3>
                <p class="text-slate-600 text-sm leading-relaxed">
                    Kepercayaan Anda adalah amanah. Seluruh dokumen pribadi Anda dikelola dalam sistem E-Document berbasis enkripsi untuk menjamin keamanan dari risiko kebocoran maupun kehilangan fisik.
                </p>
            </div>
        </div>

        <div class="mt-20 mb-12">
            <div class="text-center mb-12">
                <span class="text-indigo-600 font-bold text-sm tracking-widest uppercase">Inovasi Pelayanan</span>
                <h2 class="text-3xl font-extrabold text-slate-900 mt-2">Transformasi Digital Untuk Nasabah</h2>
                <div class="w-16 h-1 bg-emerald-500 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
                <div class="p-8 md:p-10">
                    <p class="text-slate-700 text-lg leading-relaxed mb-6">
                        Demi meningkatkan kualitas pelayanan kepada nasabah, PT. Mekar Harum Dinamika terus berinovasi dengan mengadopsi <strong>Sistem Informasi Manajemen Dokumen Berbasis Website (E-Document System)</strong>.
                    </p>
                    <p class="text-slate-600 leading-relaxed mb-8">
                        Langkah digitalisasi ini secara langsung berdampak pada kepuasan nasabah. Karyawan kami kini dapat melacak status pengajuan Anda secara real-time, memberikan update informasi yang akurat, serta menghilangkan risiko keterlambatan akibat pengelolaan dokumen fisik.
                    </p>

                    <div class="grid md:grid-cols-2 gap-6 bg-slate-50 rounded-xl p-6 border border-slate-100">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Dampak ke Nasabah</p>
                            <h4 class="text-indigo-600 font-bold mb-1">Informasi Lebih Transparan</h4>
                            <p class="text-xs text-slate-500">Nasabah bisa mendapatkan kepastian status pengajuan dengan lebih cepat dari tim kami.</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Platform Sistem</p>
                            <h4 class="text-emerald-600 font-bold mb-1">Sistem Terpusat & Aman</h4>
                            <p class="text-xs text-slate-500">Dokumen diunggah ke dalam database aman, menjamin tidak ada berkas nasabah yang tercecer.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="bg-slate-900 rounded-2xl p-8 md:p-10 text-white relative overflow-hidden shadow-2xl border-t-4 border-indigo-500 mt-16">
            <div class="absolute -right-10 -bottom-10 opacity-10">
                <svg width="200" height="200" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
            </div>
            
            <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
                <div class="w-32 h-32 bg-slate-800 rounded-full border-4 border-indigo-500 flex items-center justify-center flex-shrink-0 shadow-xl overflow-hidden relative">
                    <span class="text-4xl font-black text-slate-600">IF</span>
                </div>
                
                <div>
                    <p class="text-indigo-400 font-bold text-xs uppercase tracking-widest mb-1">System Developer & Researcher</p>
                    <h3 class="text-3xl font-extrabold mb-2">Ilman Fahmi</h3>
                    <p class="text-slate-400 mb-4 max-w-lg leading-relaxed text-sm">
                        Mahasiswa Akhir (S1) Program Studi Sistem Informasi. Bertanggung jawab atas analisis, perancangan database, pengkodean logika (*backend*), hingga perancangan antarmuka (*frontend*) sistem PT. MHD.
                    </p>
                    
                    <div class="flex items-center gap-4 border-t border-slate-700 pt-4 mt-4">
                        <div class="text-sm">
                            <span class="text-slate-500 block text-[10px] uppercase font-bold tracking-wider mb-1">Topik Penelitian / Tugas Akhir</span>
                            <span class="font-semibold text-emerald-400 block max-w-2xl leading-relaxed">"Implementasi Sistem Informasi Manajemen Dokumen Pengajuan Pinjaman Berbasis Website Guna Meningkatkan Efisiensi Kerja Pada PT. MHD Menggunakan Metode Agile."</span>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

    </main>

    <footer class="bg-slate-900 pt-16 pb-8 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center border-b border-slate-700 pb-8 mb-8 gap-6">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo MHD" class="h-10 w-auto object-contain">
                    <div class="h-6 border-l-2 border-slate-600"></div>
                    <span class="text-slate-400 font-bold tracking-widest text-sm uppercase">PT. MEKAR HARUM DINAMIKA</span>
                </div>
                
            </div>
            <div class="text-center md:text-left text-slate-500 text-xs font-semibold leading-relaxed">
                <p>&copy; 2026 PT Mekar Harum Dinamika. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>