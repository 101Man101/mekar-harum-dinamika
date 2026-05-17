<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. MHD - Kredit PNS & Manajemen Dokumen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #0A0A0A; /* Warna hitam pekat seperti referensi */
            color: #ffffff;
        }
        
        /* Animasi untuk Marquee (Teks Berjalan) */
        .marquee-container {
            overflow: hidden;
            white-space: nowrap;
            width: 100%;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1rem 0;
        }
        .marquee-content {
            display: inline-block;
            animation: marquee 20s linear infinite;
        }
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
    </style>
</head>
<body class="antialiased selection:bg-blue-600 selection:text-white overflow-x-hidden">

    <div class="absolute top-0 right-0 w-[600px] md:w-[800px] h-[800px] bg-blue-600/20 rounded-full blur-[120px] pointer-events-none -translate-y-1/4 translate-x-1/4"></div>

    <div class="sticky top-6 px-4 md:px-6 max-w-7xl mx-auto z-50 transition-all duration-300">
        <nav class="flex flex-col md:flex-row justify-between items-center gap-4 px-6 md:px-8 py-3.5 bg-white/5 backdrop-blur-md border border-white/10 rounded-full shadow-2xl">
            
            <div class="flex items-center gap-12 w-full md:w-auto justify-between md:justify-start">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo MHD" class="h-7 w-auto object-contain">
                    </div>
                    <span class="text-sm md:text-base font-bold tracking-widest uppercase text-white">PT. Mekar Harum Dinamika</span>
                </div>
            </div>

            <div class="flex items-center gap-6 text-sm">
                <a href="{{ route('login') }}" class="font-medium text-slate-300 hover:text-white transition-colors px-5 py-2 rounded-full hover:bg-white/10">
                    MASUK
                </a>
            </div>
            
        </nav>
    </div>

    <section class="relative z-10 max-w-7xl mx-auto px-6 pt-20 pb-32">
        <div class="max-w-9xl">
            <h1 class="text-9xl md:text-[6.5rem] font-medium leading-[1] tracking-tight mb-12">
                KREDIT <br>
                <span class="text-blue-600 italic font-light">PEGAWAI NEGERI SIPIL</span> <br>
                TERPERCAYA.
            </h1>

            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('login') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-full font-medium text-center transition-colors">
                    Mulai Pengajuan
                </a>
                <a href="#" class="px-8 py-4 bg-transparent border border-slate-600 hover:border-white text-white rounded-full font-medium text-center transition-colors">
                    Pelajari Sistem
                </a>
            </div>
        </div>
    </section>

    <div class="marquee-container bg-[#0A0A0A] relative z-10">
        <div class="marquee-content text-xl md:text-2xl font-light tracking-wide text-slate-400">
            PENGELOLAAN DOKUMEN DIGITAL <span class="text-blue-500 font-medium px-4">&bull;</span> PENCAIRAN TERCEPAT <span class="text-blue-500 font-medium px-4">&bull;</span> TANPA AGUNAN ASET <span class="text-blue-500 font-medium px-4">&bull;</span> SLA DI BAWAH 24 JAM <span class="text-blue-500 font-medium px-4">&bull;</span> PENGELOLAAN DOKUMEN DIGITAL <span class="text-blue-500 font-medium px-4">&bull;</span> PENCAIRAN TERCEPAT <span class="text-blue-500 font-medium px-4">&bull;</span> TANPA AGUNAN ASET <span class="text-blue-500 font-medium px-4">&bull;</span> SLA DI BAWAH 24 JAM <span class="text-blue-500 font-medium px-4">&bull;</span>
        </div>
    </div>

    <section class="max-w-7xl mx-auto px-6 py-32">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="text-slate-300 font-light leading-relaxed text-lg max-w-lg">
                PT. MHD mengelola layanan pembiayaan dan kredit khusus PNS melalui sistem Online. Dengan digitalisasi berkas seperti E-KTP dan SK Pegawai, kami membantu Anda memangkas birokrasi yang rumit.
                <br><br>
                Sistem Manajemen Dokumen berbasis web kami memberikan fleksibilitas saat Anda membutuhkannya, untuk memastikan pengajuan disetujui lebih cepat.
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Tim MHD" class="w-full h-80 object-cover rounded-[2rem] grayscale hover:grayscale-0 transition-all duration-700 opacity-80">
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid md:grid-cols-12 gap-8 items-start">
            <div class="md:col-span-4">
                <h2 class="text-4xl md:text-5xl font-light tracking-tight">FAKTA <br>KINERJA</h2>
            </div>
            
            <div class="md:col-span-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="border-l-2 border-blue-600 pl-6">
                    <h3 class="text-3xl md:text-4xl font-medium mb-2">1,000+</h3>
                    <p class="text-sm text-slate-400 leading-tight">Nasabah Aktif &<br>Pengajuan Sukses</p>
                </div>
                <div class="border-l-2 border-blue-600 pl-6">
                    <h3 class="text-3xl md:text-4xl font-medium mb-2">&lt; 24 Jam</h3>
                    <p class="text-sm text-slate-400 leading-tight">SLA Verifikasi<br>Dokumen Digital</p>
                </div>
                <div class="border-l-2 border-blue-600 pl-6">
                    <h3 class="text-3xl md:text-4xl font-medium mb-2">100%</h3>
                    <p class="text-sm text-slate-400 leading-tight">Sistem Paperless<br>& Aman</p>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-32">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl md:text-6xl font-light tracking-tight leading-tight uppercase">
                    <span class="text-blue-600">Layanan</span> YANG <br>MENGERTI KEBUTUHAN ANDA
                </h2>
            </div>
            <div class="max-w-md">
                <p class="text-slate-300 font-light leading-relaxed mb-8">
                    Baik Anda membutuhkan dana pendidikan, renovasi rumah, atau modal usaha prapensiun, PT. MHD menawarkan angsuran anuitas kompetitif dengan tenor hingga menjelang masa purna tugas.
                </p>
                <a href="{{ route('simulasi') }}" class="inline-block px-10 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-full font-medium transition-colors">
                    Lihat Simulasi
                </a>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 pb-32">
        <div class="bg-white rounded-[2.5rem] overflow-hidden flex flex-col md:flex-row items-stretch">
            
            <div class="p-12 md:p-16 flex-1 flex flex-col justify-center">
                <h2 class="text-4xl md:text-5xl font-light text-slate-900 tracking-tight leading-tight mb-6 uppercase">
                    <span class="text-blue-600">SISTEM E-DOC</span> YANG <br>MEMBERIKAN KONTROL
                </h2>
                <p class="text-slate-600 font-medium leading-relaxed mb-10 max-w-md">
                    Sistem Manajemen Dokumen cerdas kami memungkinkan Anda melacak status pengajuan, memantau validasi berkas, dan menerima pencairan dana langsung ke rekening payroll dengan aman.
                </p>
                <div>
                    <a href="{{ route('login') }}" class="inline-block px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-full font-medium transition-colors">
                        Masuk ke Portal
                    </a>
                </div>
            </div>
            
            <div class="md:w-[40%] bg-slate-100 relative min-h-[300px]">
                <img src="https://images.unsplash.com/photo-1550684848-fac1c5b4e853?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Abstract Blue" class="absolute inset-0 w-full h-full object-cover">
            </div>
        </div>
    </section>

    <footer class="border-t border-white/10 pt-10 pb-10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-500 font-light">
            <div>&copy; 2026 PT. Mekar Harum Dinamika. All rights reserved.</div>
            <div class="flex gap-6">
    <a href="{{ route('privacy') }}" class="hover:text-white transition">Kebijakan Privasi</a>
    <a href="{{ route('terms') }}" class="hover:text-white transition">Syarat Ketentuan</a>
</div>
        </div>
    </footer>

</body>
</html>