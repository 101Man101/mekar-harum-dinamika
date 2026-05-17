<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanNasabahExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $nasabahs;

    public function __construct($nasabahs)
    {
        $this->nasabahs = $nasabahs;
    }

    public function view(): View
    {
        // Kita akan membuat file Excel ini menggunakan desain dari Blade HTML!
        return view('admin.laporan.excel_view', [
            'nasabahs' => $this->nasabahs
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        // Memberikan warna background biru muda dan teks tebal pada Header Tabel (Baris ke-6)
        $sheet->getStyle('A6:I6')->getFont()->setBold(true);
        $sheet->getStyle('A6:I6')->getFill()
              ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setARGB('FFD9E1F2');

        // Memberikan Garis Tabel (Border) agar rapi
        $highestRow = $sheet->getHighestRow();
        $sheet->getStyle('A6:I' . $highestRow)->getBorders()->getAllBorders()
              ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    }
}