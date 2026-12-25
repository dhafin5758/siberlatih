<?php

namespace App\Exports;

use Illuminate\Support\Collection;

class StudentProgressExport extends BaseReportExport
{
    public function __construct(private readonly Collection $students) {}

    protected function sheetTitle(): string
    {
        return 'Rekap Progres Siswa';
    }

    protected function headings(): array
    {
        return ['Nama Siswa', 'NISN', 'Jurusan', 'Kelas', 'Angkatan', 'Jumlah Solve', 'Write-up Diterima', 'Total Poin', 'Solve Terakhir'];
    }

    protected function rows(): array
    {
        return $this->students->map(fn ($row): array => [
            $row['name'],
            $row['nisn'],
            $row['jurusan'],
            $row['kelas'],
            $row['angkatan'],
            $row['solves_count'],
            $row['accepted_writeups_count'],
            $row['points_total'],
            $row['last_solve_at'] ?? '-',
        ])->all();
    }
}
