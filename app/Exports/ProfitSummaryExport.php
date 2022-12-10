<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithDefaultStyles;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProfitSummaryExport implements FromView, ShouldAutoSize, WithDefaultStyles, WithColumnFormatting, WithStyles
{
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function defaultStyles(Style $defaultStyle)
    {
        return [
            'alignment' => [
                'indent' => 1,
                'vertical' => Alignment::VERTICAL_CENTER,
                'horizontal' => Alignment::HORIZONTAL_LEFT,
            ]
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:B2')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $range = 0;
        if (count($this->data['incomes']) > count($this->data['expenses'])) {
            $range = count($this->data['incomes']);
        } else {
            $range = count($this->data['expenses']);
        }

        $maxRow = $range + 6;

        $sheet->getStyle("D6:D$maxRow")->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
            ]
        ]);

        $sheet->getStyle("H6:H$maxRow")->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
            ]
        ]);

        $extraRow = $maxRow + 1;
        $exExtraRow = $extraRow + 1;
        $sheet->getStyle("A$extraRow:H$exExtraRow")->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
            ]
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }

    public function view(): View
    {
        return view('excel.profit-summary-report', [
            'data' => $this->data,
        ]);
    }
}
