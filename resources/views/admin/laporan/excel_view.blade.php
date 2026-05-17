<table>
    <tr>
        <td colspan="9" style="font-weight: bold; font-size: 16px;">PT. MEKAR HARUM DINAMIKA</td>
    </tr>
    <tr>
        <td colspan="9">Laporan Rekapitulasi Pengajuan Kredit</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">Tanggal Cetak</td>
        <td style="font-weight: bold;">: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} WIB</td>
        <td colspan="7"></td>
    </tr>
    <tr>
        <td style="font-weight: bold;">Dicetak Oleh</td>
        <td style="font-weight: bold;">: {{ auth()->user()->name }}</td>
        <td colspan="7"></td>
    </tr>
    <tr>
        <td colspan="9"></td> </tr>
    
    <tr>
        <th>NO</th>
        <th>NIP</th>
        <th>NAMA NASABAH</th>
        <th>BANK TUJUAN</th>
        <th>MARKETING</th>
        <th>STATUS</th>
        <th>TANGGAL PENGAJUAN</th>
        <th>PLAFON PINJAMAN (Rp)</th>
    </tr>

    @php $totalNominal = 0; @endphp
    @foreach($nasabahs as $index => $nasabah)
        @php $totalNominal += $nasabah->nominal_pinjaman; @endphp
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td style="mso-number-format:'\@';">{{ $nasabah->nip }}</td>
            <td>{{ strtoupper($nasabah->nama_lengkap) }}</td>
            <td>{{ $nasabah->bank->nama_bank ?? '-' }}</td>
            <td>{{ $nasabah->marketing->name ?? '-' }}</td>
            <td style="font-weight: bold;">{{ strtoupper($nasabah->status_pengajuan) }}</td>
            <td>{{ $nasabah->created_at->format('d/m/Y') }}</td>
            <td style="text-align: right;">{{ number_format($nasabah->nominal_pinjaman, 0, ',', '.') }}</td>
        </tr>
    @endforeach

    <tr>
        <td colspan="8" style="font-weight: bold; text-align: right;">TOTAL KESELURUHAN</td>
        <td style="font-weight: bold; text-align: right; background-color: #f3f4f6;">
            {{ number_format($totalNominal, 0, ',', '.') }}
        </td>
    </tr>
</table>