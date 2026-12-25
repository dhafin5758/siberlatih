<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Aktivitas Mentor (RPT-03)</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #18181b; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        p { font-size: 10px; color: #52525b; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d4d4d8; padding: 6px 8px; text-align: left; }
        th { background-color: #f4f4f5; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laporan Rekap Aktivitas Mentor (RPT-03) — SiberLatih SMKN 4</h1>
    <p>Dicetak pada: {{ now()->format('Y-m-d H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Nama Mentor</th>
                <th>Email</th>
                <th>Jenis Mentor</th>
                <th>Status</th>
                <th>Materi</th>
                <th>Challenge</th>
                <th>Total Aktivitas</th><th>Write-up Direview</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mentors as $row)
                <tr>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ $row['email'] }}</td>
                    <td>{{ $row['mentor_type'] }}</td>
                    <td>{{ $row['status'] }}</td>
                    <td>{{ $row['materials_count'] }}</td>
                    <td>{{ $row['challenges_count'] }}</td>
                    <td>{{ $row['activities_count'] }}</td><td>{{ $row['reviewed_writeups_count'] }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
