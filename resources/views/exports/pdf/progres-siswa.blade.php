<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Progres Siswa (RPT-01)</title>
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
    <h1>Laporan Rekap Progres Siswa (RPT-01) — SiberLatih SMKN 4</h1>
    <p>Dicetak pada: {{ now()->format('Y-m-d H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th>NISN</th>
                <th>Jurusan</th>
                <th>Kelas</th>
                <th>Angkatan</th>
                <th>Solves</th><th>Write-up Diterima</th>
                <th>Total Poin</th>
                <th>Solve Terakhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $row)
                <tr>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ $row['nisn'] }}</td>
                    <td>{{ $row['jurusan'] }}</td>
                    <td>{{ $row['kelas'] }}</td>
                    <td>{{ $row['angkatan'] }}</td>
                    <td>{{ $row['solves_count'] }}</td><td>{{ $row['accepted_writeups_count'] }}</td>
                    <td>{{ $row['points_total'] }}</td>
                    <td>{{ $row['last_solve_at'] ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="9">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
