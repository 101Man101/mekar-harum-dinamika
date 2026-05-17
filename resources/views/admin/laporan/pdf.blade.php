<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengajuan Kredit - PT MHD</title>
    <style>
        /* Menggunakan font formal standar laporan resmi */
        body { font-family: 'Times New Roman', Times, serif; font-size: 11px; color: #000; line-height: 1.3; }
        
        /* Desain Kop Surat */
        .kop-surat { width: 100%; border-bottom: 3px solid #000; padding-bottom: 8px; margin-bottom: 20px; text-align: center; }
        .kop-surat h1 { margin: 0; font-size: 22px; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; }
        .kop-surat p { margin: 3px 0; font-size: 12px; }
        
        /* Judul & Meta Informasi */
        .judul-laporan { text-align: center; font-size: 14px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase; text-decoration: underline; }
        .info-filter { margin-bottom: 15px; font-size: 11px; }
        
        /* Desain Tabel Formal */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 1px solid #000; }
        th { background-color: #e5e7eb; padding: 8px 5px; text-align: center; font-weight: bold; font-size: 11px; vertical-align: middle; text-transform: uppercase; }
        td { padding: 6px 5px; font-size: 11px; vertical-align: top; }
        
        /* Utilitas Teks */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .bg-light { background-color: #f9fafb; }
        
        /* Blok Tanda Tangan */
        .ttd-container { width: 100%; margin-top: 30px; page-break-inside: avoid; }
        .ttd-box { float: right; width: 250px; text-align: center; }
        .ttd-box p { margin: 0 0 70px 0; }
        .ttd-name { font-weight: bold; text-decoration: underline; margin: 0; font-size: 12px; }
        .ttd-jabatan { margin: 0; font-size: 11px; }
        .clear { clear: both; }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h1>PT. MEKAR HARUM DINAMIKA</h1>
        <p>Gedung Perkantoran Mekar, Jl. Jend. Sudirman No. 123, Tangerang, Banten 15114</p>
        <p>Telp: (021) 555-1234 | Email: info@mekarharum.co.id | Website: www.mekarharum.co.id</p>
    </div>

    <div class="judul-laporan">Laporan Rekapitulasi Pengajuan Kredit</div>

    <div class="info-filter">
        <table style="width: 40%; border: none; margin-bottom: 0;">
            <tr><td style="border: none; padding: 2px 0; width: 100px;">Tanggal Cetak</td><td style="border: none; padding: 2px 0;">: {{ \Carbon\Carbon::now()->translatedFormat('d F Y - H:i') }} WIB</td></tr>
            <tr><td style="border: none; padding: 2px 0;">Dicetak Oleh</td><td style="border: none; padding: 2px 0;">: {{ Auth::user()->name }} (Admin)</td></tr>
            <tr><td style="border: none; padding: 2px 0;">Total Data</td><td style="border: none; padding: 2px 0;">: {{ $nasabahs->count() }} Pengajuan</td></tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">NO</th>
                <th width="15%">NIP</th>
                <th width="23%">NAMA NASABAH</th>
                <th width="18%">INSTANSI & BANK</th>
                <th width="15%">MARKETING</th>
                <th width="10%">STATUS</th>
                <th width="15%" class="text-right">PLAFON (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $totalSemua = 0; @endphp
            @forelse($nasabahs as $index => $nasabah)
                @php $totalSemua += $nasabah->nominal_pinjaman; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $nasabah->nip }}</td>
                    <td><span class="font-bold">{{ $nasabah->nama_lengkap }}</span></td>
                    <td>
                        {{ $nasabah->instansi->nama_instansi ?? '-' }}<br>
                        <i>Bank: {{ $nasabah->bank->nama_bank ?? '-' }}</i>
                    </td>
                    <td class="text-center">{{ $nasabah->marketing->name ?? '-' }}</td>
                    <td class="text-center font-bold">{{ strtoupper($nasabah->status_pengajuan) }}</td>
                    <td class="text-right font-bold">{{ number_format($nasabah->nominal_pinjaman, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px;">Tidak ada data yang ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="text-right font-bold" style="padding: 10px;">TOTAL KESELURUHAN</td>
                <td class="text-right font-bold bg-light" style="padding: 10px;">
                    Rp {{ number_format($totalSemua, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="ttd-container">
        <div class="ttd-box">
            <p>Tangerang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>Mengetahui,</p>
            <p class="ttd-name">Bpk. Direktur Utama, S.E., M.Si.</p>
            <p class="ttd-jabatan">Pimpinan PT. Mekar Harum Dinamika</p>
        </div>
        <div class="clear"></div>
    </div>

</body>
</html>