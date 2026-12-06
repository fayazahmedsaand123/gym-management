<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportExport implements FromArray, ShouldAutoSize, WithColumnWidths, WithStyles, WithTitle
{
    public function __construct(
        private string $title,
        private string $period,
        private array $summary,
        private array $tables
    ) {}

    public function array(): array
    {
        $rows = [
            [$this->title],
            ['Period', $this->period],
            ['Generated', now()->format('d M Y, h:i A')],
            [],
        ];

        foreach ($this->summary as $item) {
            $rows[] = [$item['label'], $item['value']];
        }

        $rows[] = [];

        foreach ($this->tables as $table) {
            $rows[] = [$table['title']];
            $rows[] = $table['headings'];

            foreach ($table['rows'] as $row) {
                $rows[] = array_values($row);
            }

            $rows[] = [];
        }

        return $rows;
    }

    public function title(): string
    {
        return mb_substr($this->title, 0, 31);
    }

    public function columnWidths(): array
    {
        $widths = ['A' => 30];

        $columns = collect($this->tables)->max(fn (array $table) => count($table['headings'])) ?? 2;

        for ($index = 2; $index <= $columns; $index++) {
            $widths[Coordinate::stringFromColumnIndex($index)] = 20;
        }

        return $widths;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 16, 'color' => ['argb' => 'FF111827']],
            ],
        ];
    }
}
