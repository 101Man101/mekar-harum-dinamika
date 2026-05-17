<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan | PT. MHD</title>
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

    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-600/10 rounded-full blur-[120px] pointer-events-none -translate-y-1/4 translate-x-1/4"></div>

    <div class="sticky top-6 px-4 md:px-6 max-w-7xl mx-auto z-50 transition-all duration-300">
        <nav class="flex flex-col md:flex-row justify-between items-center gap-4 px-6 md:px-8 py-3.5 bg-white/5 backdrop-blur-md border border-white/10 rounded-full shadow-2xl">
            <div class="flex items-center gap-12 w-full md:w-auto justify-between md:justify-start">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="flex items-center justify-center transition-transform group-hover:scale-105">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo MHD" class="h-7 w-auto object-contain">
                    </div>
                    <span class="text-sm md:text-base font-bold tracking-widest uppercase text-white">PT. Mekar Harum Dinamika</span>
                </a>
            </div>
            <div class="flex items-center gap-6 text-sm">
                <a href="{{ route('login') }}" class="font-medium text-slate-300 hover:text-white transition-colors px-5 py-2 rounded-full hover:bg-white/10">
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
            Syarat & <span class="text-blue-600 font-medium">Ketentuan</span>
        </h1>
        <p class="text-slate-400 font-light text-lg">
            Pembaruan Terakhir: 17 Mei 2026
        </p>
    </header>

    <section class="relative z-10 max-w-4xl mx-auto px-6 py-16">
        <div class="prose prose-invert prose-slate max-w-none prose-headings:font-medium prose-headings:tracking-tight prose-a:text-blue-500 hover:prose-a:text-blue-400">
            
            <p class="text-slate-300 leading-relaxed text-lg mb-10">
                Selamat datang di portal e-Document PT. Mekar Harum Dinamika. Dengan mengakses atau menggunakan sistem kami, Anda (Nasabah) setuju untuk terikat oleh syarat dan ketentuan berikut ini. Harap baca dengan saksama sebelum mengajukan fasilitas kredit.
            </p>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">1. Ketentuan Umum dan Kelayakan</h3>
            <p class="text-slate-400 leading-relaxed mb-4">
                Fasilitas kredit yang disediakan melalui platform PT. MHD dikhususkan untuk kriteria nasabah berikut:
            </p>
            <ul class="list-disc pl-6 text-slate-400 space-y-2 mb-8">
                <li>Berstatus sebagai Pegawai Negeri Sipil (PNS) aktif atau Pegawai BUMN yang memiliki Surat Keputusan (SK) Pengangkatan resmi (80% atau 100%).</li>
                <li>Warga Negara Indonesia (WNI) yang berdomisili di wilayah kerja operasional PT. MHD.</li>
                <li>Sisa masa kerja sebelum memasuki masa purna tugas (pensiun) harus mencukupi sesuai dengan tenor pinjaman yang diajukan.</li>
            </ul>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">2. Proses Pengajuan dan Verifikasi Digital</h3>
            <p class="text-slate-400 leading-relaxed mb-8">
                Seluruh pengajuan fasilitas kredit dilakukan melalui input Sistem Informasi Manajemen Dokumen oleh staf Marketing kami. Anda wajib memastikan seluruh informasi dan dokumen digital (E-KTP, SK, Slip Gaji) yang diberikan adalah <strong>benar, sah, dan tidak dipalsukan</strong>. PT. MHD berhak menolak pengajuan kredit secara sepihak apabila ditemukan ketidaksesuaian atau indikasi manipulasi data.
            </p>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">3. Mekanisme Pembayaran (Payroll)</h3>
            <p class="text-slate-400 leading-relaxed mb-8">
                Untuk menjaga kelancaran angsuran dan keamanan bersama, Nasabah menyetujui bahwa pembayaran angsuran kredit bulanan akan dilakukan melalui sistem pemotongan gaji otomatis (Auto-debet/Payroll) dari instansi tempat Nasabah bekerja, yang disalurkan ke rekening bank mitra yang ditunjuk oleh PT. MHD.
            </p>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">4. Bunga dan Biaya Lainnya</h3>
            <p class="text-slate-400 leading-relaxed mb-8">
                Perhitungan bunga menggunakan metode Anuitas sesuai dengan ketentuan Bank Indonesia (BI) dan kesepakatan mitra perbankan. Selain bunga, Nasabah mungkin dikenakan biaya administrasi, biaya asuransi jiwa (kredit), dan biaya provisi yang akan dipotong langsung saat pencairan dana. Rincian persentase akan diinformasikan secara transparan pada dokumen perjanjian cetak sebelum dana dicairkan.
            </p>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">5. Keamanan Akun dan E-Document</h3>
            <p class="text-slate-400 leading-relaxed mb-8">
                Staf Marketing dan Admin (Verifikator) kami mematuhi kode etik kerahasiaan data yang ketat. Anda memahami bahwa PT. MHD tidak akan pernah meminta kata sandi rekening, PIN ATM, atau kode OTP milik Anda. Segala kelalaian pihak Nasabah dalam menjaga kerahasiaan data perbankan pribadinya berada di luar tanggung jawab PT. MHD.
            </p>

            <h3 class="text-2xl text-white mt-12 mb-4 border-l-4 border-blue-600 pl-4">6. Perselisihan Hukum</h3>
            <p class="text-slate-400 leading-relaxed mb-8">
                Segala perselisihan yang timbul dari pelaksanaan syarat dan ketentuan ini akan diselesaikan secara musyawarah untuk mufakat. Apabila tidak tercapai kesepakatan, maka para pihak sepakat untuk menyelesaikannya melalui kepaniteraan Pengadilan Negeri di wilayah kantor pusat PT. Mekar Harum Dinamika.
            </p>
        </div>
    </section>

    <footer class="border-t border-white/10 pt-10 pb-10 mt-12">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-500 font-light">
            <div>&copy; {{ date('Y') }} PT. Mekar Harum Dinamika. All rights reserved.</div>
            <div class="flex gap-6">
                <a href="{{ route('privacy') }}" class="hover:text-white transition">Kebijakan Privasi</a>
                <a href="{{ route('terms') }}" class="text-white hover:text-blue-500 transition">Syarat Ketentuan</a>
            </div>
        </div>
    </footer>

</body>
</html>