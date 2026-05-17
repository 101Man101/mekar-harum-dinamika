<?php

namespace App\Exports;

use App\Models\Nasabah;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class NasabahExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithEvents
{
    public function collection()
    {
        return Nasabah::with('marketing')->get();
    }

    // Tentukan baris-baris awal di Excel (Termasuk Kop Surat)
    public function headings(): array
    {
        return [
            ['PT. MEKAR HARUM DINAMIKA'], // Baris 1: Nama Perusahaan
            ['LAPORAN DATA PENGAJUAN KREDIT PNS'], // Baris 2: Nama Laporan
            ['Dicetak pada: ' . \Carbon\Carbon::now()->format('d F Y - H:i')], // Baris 3: Tanggal Cetak
            [], // Baris 4: Kosong (sebagai jarak)
            [   // Baris 5: Judul Kolom Tabel
                'NO',
                'NIP',
                'NAMA LENGKAP',
                'INSTANSI',
                'NOMOR HP (WA)',
                'MARKETING',
                'STATUS PENGAJUAN',
                'TANGGAL INPUT',
            ]
        ];
    }

    // Format Data (Huruf Kapital Semua agar lebih formal)
    public function map($nasabah): array
    {
        static $rowNumber = 0;
        $rowNumber++;

        return [
            $rowNumber,
            "'" . $nasabah->nip, // Tanda petik agar NIP aman di Excel
            strtoupper($nasabah->nama_lengkap),
            strtoupper($nasabah->instansi),
            "'" . $nasabah->nomor_hp,
            strtoupper($nasabah->marketing->name),
            strtoupper($nasabah->status_pengajuan),
            $nasabah->created_at->format('d-m-Y'),
        ];
    }

    // Fungsi Styling Lanjutan (Borders, Merge Cells, Rata Tengah)
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastColumn = $sheet->getHighestColumn();

                // 1. Merge Cells untuk Kop Surat (Baris 1, 2, 3)
                $sheet->mergeCells('A1:' . $lastColumn . '1');
                $sheet->mergeCells('A2:' . $lastColumn . '2');
                $sheet->mergeCells('A3:' . $lastColumn . '3');

                // 2. Style Kop Perusahaan (Besar & Tebal)
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                ]);
                
                // 3. Style Nama Laporan
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                ]);

                // 4. Style Tanggal Cetak (Rata Kanan, Miring)
                $sheet->getStyle('A3')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 10],
                    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT],
                ]);

                // 5. Style Header Tabel (Baris 5) - Abu-abu Formal
                $sheet->getStyle('A5:' . $lastColumn . '5')->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFD9D9D9'] // Warna abu-abu (Light Gray)
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // 6. Buat Garis Tabel (Borders) Hitam Tegas untuk semua data
                $sheet->getStyle('A5:' . $lastColumn . $lastRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => 'FF000000'],
                        ],
                    ],
                ]);

                // 7. Merapikan isi teks: Rata tengah untuk Nomor, NIP, Status, dan Tanggal
                $sheet->getStyle('A6:B' . $lastRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('G6:H' . $lastRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            },
        ];
    }
}