<?php

namespace App\Exports;

use Illuminate\Support\Collection;

class ChallengeRecapExport extends BaseReportExport
{
    public function __construct(private readonly Collection $challenges)
    {
    }

    protected function sheetTitle(): string
    {
        return 'Rekap Challenge';
    }

    protected function headings(): array
    {
        return ['Judul Challenge', 'Kategori', 'Kesulitan', 'Poin', 'Status', 'Author', 'Total Solve', 'Tanggal Dibuat'];
    }

    protected function rows(): array
    {
        return $this->challenges->map(fn ($row): array => [
            $row['title'],
            $row['category'],
            $row['difficulty'],
            $row['points'],
            $row['status'],
            $row['author'],
            $row['solves_count'],
            $row['created_at'],
        ])->all();
    }
}
