<?php

namespace App\Exports;

use Illuminate\Support\Collection;

class MentorActivityExport extends BaseReportExport
{
    public function __construct(private readonly Collection $mentors) {}

    protected function sheetTitle(): string
    {
        return 'Rekap Aktivitas Mentor';
    }

    protected function headings(): array
    {
        return ['Nama Mentor', 'Email', 'Jenis Mentor', 'Status', 'Materi Dibuat', 'Challenge Dibuat', 'Total Aktivitas', 'Write-up Direview'];
    }

    protected function rows(): array
    {
        return $this->mentors->map(fn ($row): array => [
            $row['name'],
            $row['email'],
            $row['mentor_type'],
            $row['status'],
            $row['materials_count'],
            $row['challenges_count'],
            $row['activities_count'],
            $row['reviewed_writeups_count'],
        ])->all();
    }
}
