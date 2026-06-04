<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;

class StudentListExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Name',
            'IC',
            'Matric',
            'Course / Program',
            'Faculty'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Get the total number of rows
        $highestRow = $sheet->getHighestRow();

        // 1. Enable Auto-Filter dropdowns on the header row (Now A to F)
        $sheet->setAutoFilter('A1:F1');

        // 2. Style the Header Row (Row 1) - Solid Green
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF5FD176'], 
            ],
        ]);

        // 3. Apply Alternating Row Colors (Zebra Striping)
        // Loop starts at row 2 (skipping the header)
        for ($row = 2; $row <= $highestRow; $row++) {
            // Check if the row number is even
            if ($row % 2 === 0) {
                $sheet->getStyle('A' . $row . ':F' . $row)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFE2EFDA'], // Very light, subtle green
                    ],
                ]);
            }
        }

        // 4. Draw thin black borders around all data cells (Now A to F)
        $sheet->getStyle('A1:F' . $highestRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => Color::COLOR_BLACK],
                ],
            ],
        ]);

        return [];
    }
}