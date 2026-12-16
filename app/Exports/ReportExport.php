<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Shared Excel layout for the allocation reports: a bold heading row, sized columns and
 * an optional bold last row for totals.
 *
 * Only real numbers are written as numbers; everything else is plain text. Company names
 * and phone numbers come from outside users, and a value such as "=HYPERLINK(...)" must
 * not run as a formula on an officer's computer. It also keeps phone numbers intact.
 */
class ReportExport extends DefaultValueBinder implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize, WithCustomValueBinder
{
    private $sheetTitle;
    private $headings;
    private $rows;
    private $hasTotalRow;

    public function __construct(string $sheetTitle, array $headings, Collection $rows, bool $hasTotalRow = false)
    {
        $this->sheetTitle = $sheetTitle;
        $this->headings = $headings;
        $this->rows = $rows;
        $this->hasTotalRow = $hasTotalRow;
    }

    public function collection()
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function title(): string
    {
        return mb_substr($this->sheetTitle, 0, 31);
    }

    public function styles(Worksheet $sheet)
    {
        $styles = [1 => ['font' => ['bold' => true]]];

        if ($this->hasTotalRow) {
            $styles[$this->rows->count() + 1] = ['font' => ['bold' => true]];
        }

        return $styles;
    }

    public function bindValue(Cell $cell, $value)
    {
        if (is_int($value) || is_float($value)) {
            return parent::bindValue($cell, $value);
        }

        $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);

        return true;
    }
}
