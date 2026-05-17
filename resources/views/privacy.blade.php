<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privasi | PT. MHD</title>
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

    <div class="absolute top-0 left-0 w-[600px] h-[600px] bg-blue-600/10 rounded-full blur-[120px] pointer-events-none -translate-y-1/4 -translate-x-1/4"></div>

    <div class="sticky top-6 px-4 md:px-6 max-w-7xl mx-auto z-50 transition-all duration-300">
        <nav class="flex flex-col md:flex-row justify-between items-center gap-4 px-6 md:px-8 py-3.5 bg-white/5 backdrop-blur-md border border-white/10 rounded-full shadow-2xl">
            <div class="flex items-center gap-12 w-full md:w-auto justify-between md:justify-start">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="flex items-center justify-center transition-transform group-hover:scale-105">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo MHD" class="h-7 w-auto object-contain">
                    </div>
                    <span class="text-sm md:text-base font-bold tracking-widest uppercase text-white">PT. Mekar Harum Dinamika</span>
                </a>
            </div>
            <div class="flex items-center gap-6 text-sm">
                <a href="{{ url('/login') }}" class="font-medium text-slate-300 hover:text-white transition-colors px-5 py-2 rounded-full hover:bg-white/10">
                    MASUK
                </a>
            </div>
        </nav>
    </div>

    <header class="relative z-10 max-w-4xl mx-auto px-6 pt-32 pb-16 text-center border-b border-white/10">
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-blue-500/10 border border-blue-500/20 rounded-full mb-6">
            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
            <span class="text-[10px] font-bold text-blue-400 uppercase tracking-widest">Legal & Kepatuhan</span>
        </div>
        <h1 class="text-4xl md:text-5xl font-light tracking-tight mb-6">
            Kebijakan <span class="text-blue-600 font-medium">Privasi</span>
        </h1>
        <p class="text-slate-400 font-light text-lg">
            Pembaruan Terakhir: 17 Mei 2026
        </p>
    </header>

    <section class="relative z-10 max-w-4xl mx-auto px-6 py-16">
        <div class="prose prose-invert prose-slate max-w-none prose-headings:font-medium prose-headings:tracking-tight prose-a:text-blue-500 hover:prose-a:text-blue-400">
            
            <p class="text-slate-300 leading-relaxed text-lg mb-10">
                PT. Mekar Harum Dinamika ("MHD", "kami", atau "milik kami") sangat menghargai privasi Anda. Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, melindungi, dan mengungkapkan informasi pribadi Anda saat menggunakan Sistem Informasi Manajemen Dokumen Pengajuan Pinjaman kami.
            </p>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">1. Informasi yang Kami Kumpulkan</h3>
            <p class="text-slate-400 leading-relaxed mb-4">
                Untuk memproses pengajuan fasilitas kredit PNS & BUMN, kami diwajibkan untuk mengumpulkan dan mendigitalisasi dokumen serta informasi berikut:
            </p>
            <ul class="list-disc pl-6 text-slate-400 space-y-2 mb-8">
                <li><strong class="text-slate-200">Informasi Identitas Pribadi:</strong> Nama lengkap, Nomor Induk Kependudukan (NIK), alamat, tanggal lahir, dan foto e-KTP.</li>
                <li><strong class="text-slate-200">Informasi Kepegawaian:</strong> Nomor Induk Pegawai (NIP), SK Pengangkatan Pegawai (80% & 100%), Kartu Pegawai (Karpeg), dan instansi tempat bekerja.</li>
                <li><strong class="text-slate-200">Informasi Finansial:</strong> Slip gaji bulanan, mutasi rekening, dan informasi rekening bank pencairan.</li>
                <li><strong class="text-slate-200">Log Sistem:</strong> Catatan waktu (audit trail) saat Anda atau agen kami melakukan input, perubahan, atau validasi dokumen ke dalam sistem.</li>
            </ul>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">2. Bagaimana Kami Menggunakan Informasi Anda</h3>
            <p class="text-slate-400 leading-relaxed mb-8">
                Informasi yang dikumpulkan hanya digunakan untuk tujuan kepatuhan operasional, antara lain:
                <br>a. Memverifikasi identitas dan kelayakan pengajuan kredit.
                <br>b. Melakukan sinkronisasi data dengan pihak Perbankan terkait (Bank BJB, Mandiri, BRI, dsb) untuk proses persetujuan (approval) dana.
                <br>c. Memberikan informasi real-time mengenai status pengajuan (SLA) kepada Anda melalui dashboard.
                <br>d. Audit internal perusahaan untuk meningkatkan efisiensi verifikasi dokumen.
            </p>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">3. Keamanan Data (E-Document Management)</h3>
            <p class="text-slate-400 leading-relaxed mb-8">
                Kami menerapkan standar keamanan industri untuk melindungi E-Dokumen Anda. Semua berkas yang diunggah ke dalam sistem dienkripsi dan disimpan di server lokal/cloud terproteksi. Akses ke dokumen ini dibatasi ketat dan hanya diberikan kepada Admin Verifikator dan Pihak Bank yang berwenang. Kami tidak pernah menjual atau menyewakan data Anda kepada pihak ketiga untuk tujuan pemasaran pemasaran.
            </p>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">4. Retensi (Penyimpanan) Dokumen</h3>
            <p class="text-slate-400 leading-relaxed mb-8">
                Kami akan menyimpan informasi dan dokumen digital Anda selama proses kredit berlangsung dan selama masa angsuran (tenor). Setelah kewajiban kredit Anda selesai, atau jika pengajuan ditolak, dokumen digital akan diarsipkan atau dihapus sesuai dengan regulasi perlindungan data yang berlaku di Indonesia (UU PDP).
            </p>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">5. Hak Anda</h3>
            <p class="text-slate-400 leading-relaxed mb-8">
                Anda berhak untuk meminta perbaikan data yang tidak akurat. Anda dapat mengajukan permohonan melalui Marketing/Admin kami yang bertugas.
            </p>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">6. Hubungi Kami</h3>
            <p class="text-slate-400 leading-relaxed mb-8">
                Jika Anda memiliki pertanyaan terkait privasi keamanan sistem kami, silakan hubungi tim dukungan kami:
                <br><br>
                <strong>PT. Mekar Harum Dinamika</strong><br>
                Divisi IT & Manajemen Data<br>
                Email: legal@mhd-finance.co.id<br>
                Telepon: (021) 555-8899
            </p>
        </div>
    </section>

    <footer class="border-t border-white/10 pt-10 pb-10 mt-12">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-500 font-light">
            <div>&copy; {{ date('Y') }} PT. Mekar Harum Dinamika. All rights reserved.</div>
            <div class="flex gap-6">
                <a href="{{ route('privacy') }}" class="text-white hover:text-blue-500 transition">Kebijakan Privasi</a>
                <a href="{{ route('terms') }}" class="hover:text-white transition">Syarat Ketentuan</a>
            </div>
        </div>
    </footer>

</body>
</html>