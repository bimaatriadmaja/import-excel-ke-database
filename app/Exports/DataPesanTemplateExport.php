<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class DataPesanTemplateExport implements FromArray, WithHeadings, WithEvents
{
    public function headings(): array
    {
        return [
            'tanggal',
            'no_hp_tujuan',
            'isi_pesan',
            'status',
            'kode_pesan',
            'no_rekening',
            'nama_nasabah',
        ];
    }

    public function array(): array
    {
        // Contoh data di row 2
        return [
            [
                '2025-01-01',
                '08123456789',
                'Contoh isi pesan',
                'false',
                'KP001',
                '1234567890123456',
                'Budi',
            ]
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // 1️⃣ Format kolom B & F sebagai TEXT seluruh sheet
                $sheet->getStyle('B:F')->getNumberFormat()
                      ->setFormatCode(NumberFormat::FORMAT_TEXT);

                // 2️⃣ Header style (row 1)
                $sheet->getStyle('A1:G1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['argb' => 'FFFFFFFF'], // putih
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FF666666'], // abu-abu
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // 3️⃣ Auto width kolom
                foreach(range('A','G') as $col){
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                // ✅ Tidak ada styling untuk row 2 (contoh data) → default Excel
            },
        ];
    }
}
