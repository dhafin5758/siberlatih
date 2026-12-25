<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

abstract class BaseReportExport
{
    /**
     * @return array<int, string>
     */
    abstract protected function headings(): array;

    /**
     * @return array<int, array<int, mixed>>
     */
    abstract protected function rows(): array;

    abstract protected function sheetTitle(): string;

    public function download(string $filename): StreamedResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(mb_substr($this->sheetTitle(), 0, 31));

        $sheet->fromArray($this->headings(), null, 'A1');
        $rows = $this->rows();
        if (! empty($rows)) {
            foreach ($rows as $rowIndex => $row) {
                foreach ($row as $columnIndex => $value) {
                    $cell = Coordinate::stringFromColumnIndex($columnIndex + 1).($rowIndex + 2);
                    $sheet->setCellValueExplicit($cell, $value, is_string($value) ? DataType::TYPE_STRING : DataType::TYPE_NUMERIC);
                }
            }
        }

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer): void {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
